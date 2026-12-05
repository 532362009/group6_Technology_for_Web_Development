# Omail Gmail setup

1. Put the `Functionalities` folder in XAMPP's `htdocs` folder. Open a terminal in `Functionalities` and run `composer install` to install PHPMailer. Check that `vendor/autoload.php` now exists in that folder.
2. On the sending Gmail account, enable 2-Step Verification and generate an [App Password](https://myaccount.google.com/apppasswords).
3. Copy `data/gmail-mail-config.example.php` to `data/gmail-mail-config.php`. Set `username` to the sending Gmail address and `app_password` to its App Password. Keep the filled-in file on the local computer.
4. Start Apache and open `http://localhost/Functionalities/index.php`. Register with an address you can check. From Sign in, open Forgot password. Request a code, enter the code you receive, change the password, and sign in with the new password.

The code expires in 10 minutes. Wait one minute between email requests. Keep the demonstration accounts and test messages out of the GitHub upload.

## If a code does not arrive

| Page message or result | What to check |
| --- | --- |
| PHPMailer is missing or could not load | Run `composer install` from the folder containing `composer.json`. On Windows, set the [Composer installer](https://getcomposer.org/doc/00-intro.md#installation-windows) to use XAMPP's `php.exe`. |
| Gmail settings are missing or invalid | Check that `data/gmail-mail-config.php` exists and matches the example file. Fill in the sending Gmail address and its 16-character App Password locally. |
| OpenSSL is disabled | Enable the OpenSSL extension in the PHP configuration used by XAMPP and restart Apache. |
| Password reset storage is unavailable | Check that Apache can write to `Functionalities/data/` and that `users.xml` is valid. Look for `Omail reset data` in the Apache or PHP error log. |
| The verification form opens but Gmail has no message | Check Spam and use the address registered in Omail. Look for `Omail reset mail` in the Apache or PHP error log. If this entry appears, check that the sender's App Password is current and that the computer can connect to `smtp.gmail.com:587`. |
