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
    'username' => 'juka-info@congoempire.org',
    'password' => 'Je suis Juka',

    // Encryption: tls or ssl
    'encryption' => 'ssl',

    // Sender identity
    'from_email' => 'juka-info@congoempire.org',
    'from_name' => 'Juka App',

];
