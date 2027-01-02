<?php

/**
 * Juka - Periodic Matching Requeue
 *
 * Requeues all candidates and published jobs
 * to refresh job matching results.
 *
 * Recommended execution: once per day via Bluehost Cron.
 */

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/matching-queue.php';

// CLI execution only.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI execution only.');
}

set_time_limit(0);

$candidatesQueued = 0;
$jobsQueued = 0;
$errors = 0;

// --------------------------------------------------
// Requeue all candidates
// --------------------------------------------------

try {

    $stmt = $pdo->query("
        SELECT user_id
        FROM candidate_profiles
        ORDER BY user_id ASC
    ");

    while ($candidate = $stmt->fetch(PDO::FETCH_ASSOC)) {

        try {

            if (enqueueCandidateMatching(
                $pdo,
                (int) $candidate['user_id']
            )) {
                $candidatesQueued++;
            }

        } catch (Throwable $e) {

            $errors++;

            error_log(
                '[Juka Requeue] Candidate #' .
                $candidate['user_id'] . ': ' .
                $e->getMessage()
            );
        }
    }

} catch (Throwable $e) {

    $errors++;

    error_log(
        '[Juka Requeue] Candidate retrieval error: ' .
        $e->getMessage()
    );
}

// --------------------------------------------------
// Requeue all published jobs
// --------------------------------------------------

try {

    $stmt = $pdo->query("
        SELECT id
        FROM jobs
        WHERE status = 'published'
        ORDER BY id ASC
    ");

    while ($job = $stmt->fetch(PDO::FETCH_ASSOC)) {

        try {

            if (enqueueJobMatching(
                $pdo,
                (int) $job['id']
            )) {
                $jobsQueued++;
            }

        } catch (Throwable $e) {

            $errors++;

            error_log(
                '[Juka Requeue] Job #' .
                $job['id'] . ': ' .
                $e->getMessage()
            );
        }
    }

} catch (Throwable $e) {

    $errors++;

    error_log(
        '[Juka Requeue] Job retrieval error: ' .
        $e->getMessage()
    );
}

// --------------------------------------------------
// Execution summary
// --------------------------------------------------

$summary = sprintf(
    '[Juka Requeue] Candidates queued: %d | Jobs queued: %d | Errors: %d',
    $candidatesQueued,
    $jobsQueued,
    $errors
);

error_log($summary);

echo $summary . PHP_EOL;

if ($errors > 0) {
    exit(1);
}

exit(0);
