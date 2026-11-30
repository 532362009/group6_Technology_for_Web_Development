<?php

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    echo $name.$email.$message;


    $configPath = "./mail_config.php";
    $autoload =__DIR__ .'/vender/autoload.php';
    $templatePath =__DIR__ . '/template/contact.html';
    $html = file_get_contents($templatePath);

    $insert = static function (string $value):string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5,'UTF-8');
};

$html = strtr($html, [
    '{{name}}' => $insert($name),
    '{{email}}' => $insert($email),
    '{{message}}' => nl2br($insert($message)),
    '{{sent_at}}' => $insert(date('Y-m-d H:i:s T')),
]);
}

$config = require $configPath;

$mail = new PHPMailer(true);
$mail-> isSMTP();
$mail-> Host = 'smtp.gmail.com';
$mail-> SMTPAuth = true;
$mail-> Username = $config['username'];
$mail-> Password = $config['app_password'];
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail-> Port = 587;
$mail-> CharSet = 'UTF-8';
$mail->setFrom($config['username'], $config['from_name']);
$mail->addAddress($config['recipient']);
$mail->addReplyTo($email, $name);

$mail->isHTML(true);

$mail->Subject = 'Web Contact From'.$name;

$mail->Body = $html;
$mail->AltBody = "new message has been recieved";   
$mail ->send();

?>