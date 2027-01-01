<?php

/**
 * Juka - Mailer Service
 *
 * Centralized PHPMailer configuration.
 *
 * Requires:
 * - Composer autoload
 * - config/mail.php
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


/**
 * Create and configure a Juka mailer instance.
 *
 * SMTP credentials are loaded from config/mail.php.
 */
function jukaMailer(): PHPMailer
{
    static $config = null;

    if ($config === null) {

        $configFile = __DIR__ . '/../config/mail.php';

        if (!file_exists($configFile)) {
            throw new RuntimeException(
                'Mail configuration file not found.'
            );
        }

        $config = require $configFile;

        if (!is_array($config)) {
            throw new RuntimeException(
                'Invalid mail configuration.'
            );
        }
    }

    $requiredSettings = [
        'host',
        'port',
        'username',
        'password',
        'encryption',
        'from_email',
        'from_name'
    ];

    foreach ($requiredSettings as $setting) {

        if (
            !isset($config[$setting]) ||
            trim((string) $config[$setting]) === ''
        ) {
            throw new RuntimeException(
                'Missing mail configuration: ' . $setting
            );
        }
    }

    $autoloadFile = __DIR__ . '/../vendor/autoload.php';

    if (!file_exists($autoloadFile)) {
        throw new RuntimeException(
            'Composer autoload file not found.'
        );
    }

    require_once $autoloadFile;

    $mail = new PHPMailer(true);

    $mail->isSMTP();

    $mail->Host = $config['host'];
    $mail->SMTPAuth = true;

    $mail->Username = $config['username'];
    $mail->Password = $config['password'];

    $mail->Port = (int) $config['port'];

    $encryption = strtolower($config['encryption']);

    if ($encryption === 'tls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } elseif ($encryption === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        throw new RuntimeException(
            'Unsupported SMTP encryption setting.'
        );
    }

    $mail->CharSet = PHPMailer::CHARSET_UTF8;
    $mail->Encoding = 'base64';

    $mail->setFrom(
        $config['from_email'],
        $config['from_name']
    );

    $mail->isHTML(true);

    $mail->SMTPDebug = 0;

    $mail->Timeout = 20;

    return $mail;
}


/**
 * Send a simple Juka HTML email.
 *
 * Returns true when the email is accepted by the SMTP server.
 * Throws an exception when sending fails.
 */
function sendJukaEmail(
    string $recipientEmail,
    string $recipientName,
    string $subject,
    string $htmlBody,
    string $plainBody
): bool {

    if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException(
            'Invalid recipient email address.'
        );
    }

    $mail = jukaMailer();

    $mail->addAddress(
        $recipientEmail,
        $recipientName
    );

    $mail->Subject = $subject;
    $mail->Body = $htmlBody;
    $mail->AltBody = $plainBody;

    return $mail->send();
}
