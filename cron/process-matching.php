<?php

/**
 * Juka - Matching Worker
 *
 * Processes candidate/job matching queue entries.
 *
 * Recommended execution:
 * PHP CLI through Bluehost Cron.
 */

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/matching.php';
require_once __DIR__ . '/../includes/matching-queue.php';
require_once __DIR__ . '/../includes/notifications.php';

// --------------------------------------------------
// Execution protection
// --------------------------------------------------

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI execution only.');
}

set_time_limit(0);

$processed = 0;
$failed = 0;
$skipped = 0;

$batchSize = 50;

// Recover tasks interrupted by previous executions.
try {
    recoverStaleMatchingQueue($pdo, 15);
} catch (Throwable $e) {
    error_log('Juka matching recovery error: ' . $e->getMessage());
}

// --------------------------------------------------
// Helper: retrieve eligible candidate IDs
// --------------------------------------------------

function jukaGetEligibleCandidates(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT cp.user_id
        FROM candidate_profiles cp
        INNER JOIN users u
            ON u.id = cp.user_id
        ORDER BY cp.user_id ASC
    ");

    return array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );
}

// --------------------------------------------------
// Helper: retrieve published job IDs
// --------------------------------------------------

function jukaGetPublishedJobs(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT id
        FROM jobs
        WHERE status = 'published'
        ORDER BY id ASC
    ");

    return array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );
}

// --------------------------------------------------
// Helper: calculate and save one match
// --------------------------------------------------

function jukaProcessCandidateJobMatch(
    PDO $pdo,
    int $candidateUserId,
    int $jobId
): void {

    // Ensure the candidate and job still exist.
    $stmt = $pdo->prepare("
        SELECT
            j.id,
            j.status
        FROM jobs j
        INNER JOIN candidate_profiles cp
            ON cp.user_id = ?
        WHERE j.id = ?
        LIMIT 1
    ");

    $stmt->execute([
        $candidateUserId,
        $jobId
    ]);

    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        return;
    }

    // Only published jobs can generate qualified matches.
    if ($job['status'] !== 'published') {

        $stmt = $pdo->prepare("
            UPDATE job_matches
            SET
                match_score = 0,
                match_status = 'not_qualified',
                calculated_at = NOW()
            WHERE candidate_user_id = ?
              AND job_id = ?
        ");

        $stmt->execute([
            $candidateUserId,
            $jobId
        ]);

        return;
    }

    // Calculate weighted matching score.
    $result = calculateJobMatch(
        $pdo,
        $candidateUserId,
        $jobId
    );

    $score = round(
        max(0, min(100, (float) ($result['match_score'] ?? 0))),
        2
    );

    $matchStatus = $score >= 60
        ? 'qualified'
        : 'not_qualified';

    // Persist score and criterion details.
    $stmt = $pdo->prepare("
        INSERT INTO job_matches (
            candidate_user_id,
            job_id,
            match_score,
            skills_score,
            experience_score,
            education_score,
            field_score,
            languages_score,
            location_score,
            match_status,
            algorithm_version,
            calculated_at
        )
        VALUES (
            :candidate_user_id,
            :job_id,
            :match_score,
            :skills_score,
            :experience_score,
            :education_score,
            :field_score,
            :languages_score,
            :location_score,
            :match_status,
            '1.0',
            NOW()
        )
        ON DUPLICATE KEY UPDATE
            match_score = VALUES(match_score),
            skills_score = VALUES(skills_score),
            experience_score = VALUES(experience_score),
            education_score = VALUES(education_score),
            field_score = VALUES(field_score),
            languages_score = VALUES(languages_score),
            location_score = VALUES(location_score),
            match_status = VALUES(match_status),
            algorithm_version = VALUES(algorithm_version),
            calculated_at = NOW()
    ");

    $stmt->execute([
        'candidate_user_id' => $candidateUserId,
        'job_id' => $jobId,
        'match_score' => $score,
        'skills_score' => $result['skills_score'] ?? 0,
        'experience_score' => $result['experience_score'] ?? 0,
        'education_score' => $result['education_score'] ?? 0,
        'field_score' => $result['field_score'] ?? 0,
        'languages_score' => $result['languages_score'] ?? 0,
        'location_score' => $result['location_score'] ?? 0,
        'match_status' => $matchStatus
    ]);

    // Queue notification only when the threshold is reached.
    if ($matchStatus === 'qualified') {

        queueJobMatchNotification(
            $pdo,
            $candidateUserId,
            $jobId
        );
    }
}

// --------------------------------------------------
// Process queue
// --------------------------------------------------

try {

    $queueItems = getPendingMatchingQueue(
        $pdo,
        $batchSize
    );

    foreach ($queueItems as $queueItem) {

        $queueId = (int) $queueItem['id'];

        // Claim task safely.
        if (!markMatchingQueueProcessing($pdo, $queueId)) {
            continue;
        }

        try {

            $entityType = $queueItem['entity_type'];
            $entityId = (int) $queueItem['entity_id'];

            if ($entityType === 'candidate') {

                // Recalculate this candidate against every
                // currently published job.
                $jobIds = jukaGetPublishedJobs($pdo);

                foreach ($jobIds as $jobId) {

                    jukaProcessCandidateJobMatch(
                        $pdo,
                        $entityId,
                        $jobId
                    );
                }

            } elseif ($entityType === 'job') {

                // Recalculate this job against every candidate.
                $candidateIds = jukaGetEligibleCandidates($pdo);

                foreach ($candidateIds as $candidateId) {

                    jukaProcessCandidateJobMatch(
                        $pdo,
                        $candidateId,
                        $entityId
                    );
                }

            } else {

                throw new RuntimeException(
                    'Unknown matching queue entity type.'
                );
            }

            completeMatchingQueue(
                $pdo,
                $queueId
            );

            $processed++;

        } catch (Throwable $e) {

            error_log(
                'Juka matching task ' .
                $queueId .
                ' failed: ' .
                $e->getMessage()
            );

            failMatchingQueue(
                $pdo,
                $queueId,
                $e->getMessage()
            );

            $failed++;
        }
    }

} catch (Throwable $e) {

    error_log(
        'Juka matching worker error: ' .
        $e->getMessage()
    );

    $failed++;
}

// --------------------------------------------------
// Execution summary
// --------------------------------------------------

error_log(
    'Juka matching worker completed. ' .
    'Processed: ' . $processed .
    ', Failed: ' . $failed .
    ', Skipped: ' . $skipped
);
