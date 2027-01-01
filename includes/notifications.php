<?php

/**
 * Juka - Job Match Notifications
 *
 * Requires:
 * - includes/mailer.php
 * - job_matches table
 * - email_notifications table
 */


/**
 * Create a notification for a qualified job match.
 *
 * A unique database constraint prevents duplicate notifications.
 * An already sent notification is never reset or sent again.
 */
function queueJobMatchNotification(
    PDO $pdo,
    int $candidateUserId,
    int $jobId
): bool {

    if ($candidateUserId <= 0 || $jobId <= 0) {
        throw new InvalidArgumentException(
            'Invalid candidate or job ID.'
        );
    }

    $stmt = $pdo->prepare("
        SELECT match_score, match_status
        FROM job_matches
        WHERE candidate_user_id = :candidate_id
          AND job_id = :job_id
        LIMIT 1
    ");

    $stmt->execute([
        'candidate_id' => $candidateUserId,
        'job_id' => $jobId
    ]);

    $match = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        !$match ||
        $match['match_status'] !== 'qualified' ||
        (float) $match['match_score'] < 60
    ) {
        return false;
    }

    $sql = "
        INSERT INTO email_notifications (
            user_id,
            job_id,
            notification_type,
            status,
            attempts,
            max_attempts,
            next_attempt_at
        )
        VALUES (
            :user_id,
            :job_id,
            'job_match',
            'pending',
            0,
            5,
            NOW()
        )
        ON DUPLICATE KEY UPDATE
            status = IF(status = 'sent', 'sent', 'pending'),
            attempts = IF(status = 'sent', attempts, 0),
            next_attempt_at = IF(status = 'sent', next_attempt_at, NOW()),
            last_error = IF(status = 'sent', last_error, NULL)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'user_id' => $candidateUserId,
        'job_id' => $jobId
    ]);

    return $stmt->rowCount() > 0;
}


/**
 * Escape values before inserting them into HTML emails.
 */
function jukaEmailEscape(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/**
 * Build the French job match email.
 */
function buildJobMatchEmail(
    array $data,
    string $jobUrl
): array {

    $candidateName = trim(
        ($data['first_name'] ?? '') . ' ' .
        ($data['last_name'] ?? '')
    );

    $jobTitle = jukaEmailEscape($data['job_title']);
    $companyName = jukaEmailEscape($data['company_name']);
    $province = jukaEmailEscape($data['province']);
    $city = jukaEmailEscape($data['city']);

    $score = number_format(
        (float) $data['match_score'],
        1,
        ',',
        ' '
    );

    $safeUrl = jukaEmailEscape($jobUrl);

    $location = trim(
        $city . ', ' . $province,
        ', '
    );

    $safeLocation = $location !== ''
        ? $location
        : 'Non précisé';

    $subject = 'Juka : une offre correspond à votre profil';

    $html = '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body style="margin:0;padding:24px;background:#F3FAFE;font-family:Arial,sans-serif;color:#243B53;">

        <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border-radius:16px;overflow:hidden;">

            <div style="background:#078ACB;padding:24px;text-align:center;">
                <h1 style="margin:0;color:#FFFFFF;font-size:28px;">Juka</h1>
                <p style="margin:8px 0 0;color:#FFFFFF;">
                    Lève-toi et bats-toi pour ton autonomie.
                </p>
            </div>

            <div style="padding:30px;">

                <h2 style="color:#07558F;">Bonjour '
                    . jukaEmailEscape($candidateName) .
                ',</h2>

                <p>
                    Une nouvelle offre d’emploi correspond à votre profil Juka.
                </p>

                <div style="background:#F3FAFE;border:1px solid #DCEEF7;border-radius:12px;padding:20px;margin:24px 0;">

                    <h3 style="margin-top:0;color:#07558F;">'
                        . $jobTitle .
                    '</h3>

                    <p><strong>Entreprise :</strong> '
                        . $companyName .
                    '</p>

                    <p><strong>Localisation :</strong> '
                        . jukaEmailEscape($safeLocation) .
                    '</p>

                    <p><strong>Correspondance :</strong>
                        <span style="color:#078ACB;font-weight:bold;">'
                            . $score .
                            ' %</span>
                    </p>

                </div>

                <div style="text-align:center;margin:30px 0;">

                    <a href="' . $safeUrl . '"
                       style="display:inline-block;background:#078ACB;color:#FFFFFF;text-decoration:none;padding:14px 26px;border-radius:8px;font-weight:bold;">

                        Voir cette offre

                    </a>

                </div>

                <p>
                    Connectez-vous à votre espace Juka pour découvrir cette opportunité.
                </p>

                <p>
                    Bonne chance dans votre recherche d’emploi !
                </p>

                <p style="margin-bottom:0;">
                    L’équipe Juka
                </p>

            </div>

            <div style="background:#F3FAFE;padding:18px;text-align:center;font-size:12px;color:#718096;">
                Cet e-mail a été envoyé automatiquement par Juka.
            </div>

        </div>

    </body>
    </html>';

    $plain = "
Bonjour {$candidateName},

Une nouvelle offre d'emploi correspond à votre profil Juka.

Poste : {$data['job_title']}
Entreprise : {$data['company_name']}
Localisation : {$safeLocation}
Correspondance : {$score} %

Consultez l'offre :
{$jobUrl}

Bonne chance dans votre recherche d'emploi !

L'équipe Juka
";

    return [
        'subject' => $subject,
        'html' => $html,
        'plain' => $plain
    ];
}


/**
 * Process one pending notification.
 *
 * The job URL must be supplied by the caller.
 *
 * Returns:
 * - sent
 * - skipped
 * - failed
 */
function processJobMatchNotification(
    PDO $pdo,
    int $notificationId,
    string $jobUrl
): string {

    if ($notificationId <= 0) {
        throw new InvalidArgumentException(
            'Invalid notification ID.'
        );
    }

    if (!filter_var($jobUrl, FILTER_VALIDATE_URL)) {
        throw new InvalidArgumentException(
            'Invalid job URL.'
        );
    }

    // Claim the notification before sending.
    $pdo->beginTransaction();

    try {

        $stmt = $pdo->prepare("
            SELECT *
            FROM email_notifications
            WHERE id = :id
            FOR UPDATE
        ");

        $stmt->execute([
            'id' => $notificationId
        ]);

        $notification = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            !$notification ||
            $notification['status'] === 'sent' ||
            $notification['status'] === 'processing' ||
            (int) $notification['attempts'] >=
                (int) $notification['max_attempts']
        ) {
            $pdo->commit();
            return 'skipped';
        }

        if (
            !in_array(
                $notification['status'],
                ['pending', 'failed'],
                true
            )
        ) {
            $pdo->commit();
            return 'skipped';
        }

        if (
            $notification['next_attempt_at'] !== null &&
            strtotime($notification['next_attempt_at']) > time()
        ) {
            $pdo->commit();
            return 'skipped';
        }

        $stmt = $pdo->prepare("
            UPDATE email_notifications
            SET
                status = 'processing',
                attempts = attempts + 1,
                last_attempt_at = NOW(),
                last_error = NULL
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $notificationId
        ]);

        $pdo->commit();

    } catch (Throwable $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }


    // Retrieve current candidate, job and match information.
    try {

        $stmt = $pdo->prepare("
            SELECT
                n.id AS notification_id,
                n.user_id,
                u.first_name,
                u.last_name,
                u.email,

                j.id AS job_id,
                j.job_title,
                j.province,
                j.city,
                j.status AS job_status,

                ep.company_name,

                jm.match_score,
                jm.match_status

            FROM email_notifications n

            INNER JOIN users u
                ON u.id = n.user_id

            INNER JOIN jobs j
                ON j.id = n.job_id

            INNER JOIN employer_profiles ep
                ON ep.id = j.employer_profile_id

            INNER JOIN job_matches jm
                ON jm.candidate_user_id = n.user_id
               AND jm.job_id = n.job_id

            WHERE n.id = :id
            LIMIT 1
        ");

        $stmt->execute([
            'id' => $notificationId
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            !$data ||
            $data['job_status'] !== 'published' ||
            $data['match_status'] !== 'qualified' ||
            (float) $data['match_score'] < 60
        ) {

            $stmt = $pdo->prepare("
                UPDATE email_notifications
                SET
                    status = 'failed',
                    attempts = max_attempts,
                    last_error = 'Job or match is no longer eligible for notification.',
                    next_attempt_at = NULL
                WHERE id = :id
                  AND status = 'processing'
            ");

            $stmt->execute([
                'id' => $notificationId
            ]);

            return 'skipped';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException(
                'Candidate email address is invalid.'
            );
        }

        $emailContent = buildJobMatchEmail(
            $data,
            $jobUrl
        );

        require_once __DIR__ . '/mailer.php';

        sendJukaEmail(
            $data['email'],
            trim($data['first_name'] . ' ' . $data['last_name']),
            $emailContent['subject'],
            $emailContent['html'],
            $emailContent['plain']
        );

        $stmt = $pdo->prepare("
            UPDATE email_notifications
            SET
                status = 'sent',
                sent_at = NOW(),
                next_attempt_at = NULL,
                last_error = NULL
            WHERE id = :id
              AND status = 'processing'
        ");

        $stmt->execute([
            'id' => $notificationId
        ]);

        return 'sent';

    } catch (Throwable $exception) {

        $stmt = $pdo->prepare("
            UPDATE email_notifications
            SET
                status = CASE
                    WHEN attempts >= max_attempts THEN 'failed'
                    ELSE 'pending'
                END,

                next_attempt_at = CASE
                    WHEN attempts = 1 THEN DATE_ADD(NOW(), INTERVAL 1 MINUTE)
                    WHEN attempts = 2 THEN DATE_ADD(NOW(), INTERVAL 5 MINUTE)
                    WHEN attempts = 3 THEN DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                    WHEN attempts = 4 THEN DATE_ADD(NOW(), INTERVAL 30 MINUTE)
                    ELSE NULL
                END,

                last_error = :last_error

            WHERE id = :id
              AND status = 'processing'
        ");

        $stmt->execute([
            'last_error' => mb_substr(
                $exception->getMessage(),
                0,
                5000
            ),
            'id' => $notificationId
        ]);

        error_log(
            '[Juka Notifications] ' .
            'Notification #' . $notificationId . ': ' .
            $exception->getMessage()
        );

        return 'failed';
    }
}
