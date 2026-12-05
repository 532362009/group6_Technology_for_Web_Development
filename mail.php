<?php
/*
 * Group 6 | Final Project Part II | 2026-12-03
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

// Load the Composer library and return the local Gmail sender settings.
function reset_mail_config() {
    $autoload = __DIR__ . '/../vendor/autoload.php';
    $configPath = __DIR__ . '/../data/gmail-mail-config.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('PHPMailer is missing. Run composer install in the Functionalities folder.');
    }
    if (!is_file($configPath)) {
        throw new RuntimeException('Gmail settings are missing. Copy data/gmail-mail-config.example.php to data/gmail-mail-config.php.');
    }
    if (!extension_loaded('openssl')) {
        throw new RuntimeException('OpenSSL is disabled. Enable it in XAMPP PHP and restart Apache.');
    }

    try {
        require_once $autoload;
        if (!class_exists(PHPMailer::class)) {
            throw new RuntimeException('PHPMailer was not found by Composer.');
        }
    } catch (Throwable $exception) {
        throw new RuntimeException('PHPMailer could not load. Run composer install with XAMPP PHP.');
    }

    try {
        $config = require $configPath;
    } catch (Throwable $exception) {
        throw new RuntimeException('Gmail settings could not be read. Check gmail-mail-config.php against the example file.');
    }

    if (!is_array($config)) {
        throw new RuntimeException('Gmail settings are invalid. Check gmail-mail-config.php against the example file.');
    }

    $sender = normalize_email(field_value($config, 'username'));
    $appPassword = str_replace(' ', '', trim(field_value($config, 'app_password')));
    if (!valid_gmail($sender) || strlen($appPassword) !== 16) {
        throw new RuntimeException('Add a sender Gmail address and its 16-character App Password to gmail-mail-config.php.');
    }

    return ['username' => $sender, 'app_password' => $appPassword];
}

// Take the sender settings, registered Gmail address and code. Return true on SMTP acceptance.
function send_reset_code($config, $email, $code) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['app_password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->Timeout = 15;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($config['username'], 'Omail');
        $mail->addAddress($email);
        $mail->Subject = 'Omail password reset code';
        $mail->Body = "Your Omail verification code is: " . $code . "\n\n"
            . "It expires in 10 minutes. If you did not request this code, you can ignore this email.";
        return $mail->send();
    } catch (MailException $exception) {
        error_log('Omail reset mail: Gmail SMTP did not accept the message. Check the sender App Password and connection to smtp.gmail.com:587.');
        return false;
    }
}
