<?php

/**
 * Juka - SMTP Configuration
 *
 * IMPORTANT:
 * Replace the placeholder values with your real SMTP credentials.
 * Never publish this file or share its password.
 */

return [

    // SMTP server
    'host' => 'mail.congoempire.org',

    // Common ports:
    // 587 = TLS
    // 465 = SSL
    'port' => 465,

    // SMTP account
    'username' => 'FTP_USERNAME',
    'password' => 'FTP_PASSWORD',

    // Encryption: tls or ssl
    'encryption' => 'ssl',

    // Sender identity
    'from_email' => 'juka-jobs@congoempire.org',
    'from_name' => 'Juka App',

];
