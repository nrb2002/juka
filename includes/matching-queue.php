<?php

/**
 * Juka - Matching Queue
 *
 * Manages candidate and job matching recalculation requests.
 *
 * Requires:
 * - includes/bootstrap.php
 * - matching_queue table
 */


/**
 * Add or refresh a matching queue entry.
 *
 * Existing entries are returned to pending status.
 */
function enqueueMatching(
    PDO $pdo,
    string $entityType,
    int $entityId
): bool {

    $allowedTypes = ['candidate', 'job'];

    if (!in_array($entityType, $allowedTypes, true)) {
        throw new InvalidArgumentException(
            'Invalid matching queue entity type.'
        );
    }

    if ($entityId <= 0) {
        throw new InvalidArgumentException(
            'Invalid matching queue entity ID.'
        );
    }

    $sql = "
        INSERT INTO matching_queue (
            entity_type,
            entity_id,
            status,
            attempts,
            available_at,
            last_error,
            processed_at
        )
        VALUES (
            :entity_type,
            :entity_id,
            'pending',
            0,
            NOW(),
            NULL,
            NULL
        )
        ON DUPLICATE KEY UPDATE
            status = 'pending',
            attempts = 0,
            available_at = NOW(),
            last_error = NULL,
            processed_at = NULL,
            updated_at = CURRENT_TIMESTAMP
    ";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'entity_type' => $entityType,
        'entity_id' => $entityId
    ]);
}


/**
 * Queue a candidate for matching recalculation.
 */
function enqueueCandidateMatching(
    PDO $pdo,
    int $candidateUserId
): bool {

    return enqueueMatching(
        $pdo,
        'candidate',
        $candidateUserId
    );
}


/**
 * Queue a job for matching recalculation.
 */
function enqueueJobMatching(
    PDO $pdo,
    int $jobId
): bool {

    return enqueueMatching(
        $pdo,
        'job',
        $jobId
    );
}


/**
 * Get pending matching queue entries.
 *
 * This function only retrieves entries.
 * It does not change their status.
 */
function getPendingMatchingQueue(
    PDO $pdo,
    int $limit = 50
): array {

    $limit = max(1, min($limit, 200));

    $sql = "
        SELECT
            id,
            entity_type,
            entity_id,
            attempts,
            available_at
        FROM matching_queue
        WHERE status IN ('pending', 'failed')
          AND available_at <= NOW()
          AND attempts < 5
        ORDER BY available_at ASC, id ASC
        LIMIT {$limit}
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


/**
 * Mark a queue entry as processing.
 */
function markMatchingQueueProcessing(
    PDO $pdo,
    int $queueId
): bool {

    $stmt = $pdo->prepare("
        UPDATE matching_queue
        SET
            status = 'processing',
            attempts = attempts + 1,
            last_error = NULL
        WHERE id = :id
          AND status IN ('pending', 'failed')
          AND attempts < 5
          AND available_at <= NOW()
    ");

    $stmt->execute([
        'id' => $queueId
    ]);

    return $stmt->rowCount() === 1;
}


/**
 * Mark a queue entry as successfully processed.
 */
function completeMatchingQueue(
    PDO $pdo,
    int $queueId
): bool {

    $stmt = $pdo->prepare("
        DELETE FROM matching_queue
        WHERE id = :id
          AND status = 'processing'
    ");

    return $stmt->execute([
        'id' => $queueId
    ]);
}


/**
 * Mark a queue entry as failed.
 *
 * Failed entries are retried with progressive delays.
 * Maximum attempts: 5.
 */
function failMatchingQueue(
    PDO $pdo,
    int $queueId,
    string $errorMessage
): bool {

    $stmt = $pdo->prepare("
        UPDATE matching_queue
        SET
            status = CASE
                WHEN attempts >= 5 THEN 'failed'
                ELSE 'pending'
            END,

            available_at = CASE
                WHEN attempts = 1 THEN DATE_ADD(NOW(), INTERVAL 1 MINUTE)
                WHEN attempts = 2 THEN DATE_ADD(NOW(), INTERVAL 5 MINUTE)
                WHEN attempts = 3 THEN DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                WHEN attempts = 4 THEN DATE_ADD(NOW(), INTERVAL 30 MINUTE)
                ELSE DATE_ADD(NOW(), INTERVAL 60 MINUTE)
            END,

            last_error = :last_error

        WHERE id = :id
          AND status = 'processing'
    ");

    return $stmt->execute([
        'last_error' => mb_substr($errorMessage, 0, 5000),
        'id' => $queueId
    ]);
}


/**
 * Recover queue entries that remained in processing
 * after a crashed or interrupted Cron execution.
 */
function recoverStaleMatchingQueue(
    PDO $pdo,
    int $minutes = 15
): int {

    $minutes = max(1, min($minutes, 1440));

    $stmt = $pdo->prepare("
        UPDATE matching_queue
        SET
            status = CASE
                WHEN attempts >= 5 THEN 'failed'
                ELSE 'pending'
            END,

            available_at = NOW(),

            last_error = 'Recovered after interrupted processing.'

        WHERE status = 'processing'
          AND updated_at < DATE_SUB(
              NOW(),
              INTERVAL {$minutes} MINUTE
          )
    ");

    $stmt->execute();

    return $stmt->rowCount();
}
