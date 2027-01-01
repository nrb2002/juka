<?php

/**
 * Juka - Process Job Match Email Notifications
 *
 * Run this script using a Bluehost Cron Job.
 *
 * Example frequency: every 5 minutes.
 */

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/notifications.php';

// This script must only run from the command line.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Access denied.');
}

set_time_limit(0);

$processed = 0;
$sent = 0;
$failed = 0;
$skipped = 0;

$batchSize = 50;

/**
 * Recover notifications that remained in processing
 * after an interrupted execution.
 */
try {
    $stmt = $pdo->prepare("
        UPDATE email_notifications
        SET
            status = CASE
                WHEN attempts >= max_attempts THEN 'failed'
                ELSE 'pending'
            END,
            next_attempt_at = CASE
                WHEN attempts >= max_attempts THEN NULL
                ELSE NOW()
            END,
            last_error = CASE
                WHEN attempts >= max_attempts
                    THEN 'Maximum attempts reached after interrupted processing.'
                ELSE 'Recovered after interrupted processing.'
            END
        WHERE status = 'processing'
          AND last_attempt_at < DATE_SUB(NOW(), INTERVAL 30 MINUTE)
    ");

    $stmt->execute();

} catch (Throwable $exception) {
    error_log(
        '[Juka Notifications Cron] Recovery error: ' .
        $exception->getMessage()
    );
}

/**
 * Retrieve notifications ready for processing.
 */
try {
    $stmt = $pdo->prepare("
        SELECT id, job_id
        FROM email_notifications
        WHERE status IN ('pending', 'failed')
          AND attempts < max_attempts
          AND (
              next_attempt_at IS NULL
              OR next_attempt_at <= NOW()
          )
        ORDER BY id ASC
        LIMIT :batch_size
    ");

    $stmt->bindValue(
        ':batch_size',
        $batchSize,
        PDO::PARAM_INT
    );

    $stmt->execute();

    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $exception) {

    error_log(
        '[Juka Notifications Cron] Retrieval error: ' .
        $exception->getMessage()
    );

    exit(1);
}

/**
 * Process each notification.
 */
foreach ($notifications as $notification) {

    $notificationId = (int) $notification['id'];
    $jobId = (int) $notification['job_id'];

    try {

        // The link opens the Juka dashboard.
        // The job detail destination can be updated
        // when the candidate job-details page is finalized.
        $jobUrl = 'https://congoempire.org'
            . rtrim(BASE_URL, '/')
            . '/dashboard.php?job_id='
            . $jobId;

        $result = processJobMatchNotification(
            $pdo,
            $notificationId,
            $jobUrl
        );

        $processed++;

        switch ($result) {

            case 'sent':
                $sent++;
                break;

            case 'failed':
                $failed++;
                break;

            default:
                $skipped++;
                break;
        }

    } catch (Throwable $exception) {

        $failed++;

        error_log(
            '[Juka Notifications Cron] Notification #' .
            $notificationId . ': ' .
            $exception->getMessage()
        );
    }
}

/**
 * Log execution summary.
 */
$summary = sprintf(
    '[Juka Notifications Cron] Processed: %d | Sent: %d | Failed: %d | Skipped: %d',
    $processed,
    $sent,
    $failed,
    $skipped
);

error_log($summary);

echo $summary . PHP_EOL;
