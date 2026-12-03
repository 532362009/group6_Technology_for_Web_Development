# Omail Gmail setup

1. Put the `Functionalities` folder in XAMPP's `htdocs` folder. Open a terminal in `Functionalities` and run `composer install` to install PHPMailer.
2. On the sending Gmail account, enable 2-Step Verification and generate an [App Password](https://myaccount.google.com/apppasswords).
3. Copy `data/gmail-mail-config.example.php` to `data/gmail-mail-config.php`. Set `username` to the sending Gmail address and `app_password` to its App Password. Keep the filled-in file on the local computer.
4. Start Apache and open `http://localhost/Functionalities/index.php`. Register with an address you can check. From Sign in, open Forgot password. Request a code, enter the code you receive, change the password, and sign in with the new password.

The code expires in 10 minutes. Wait one minute between email requests. If the email does not arrive, check Spam and the XAMPP Apache/PHP error log. Keep the demonstration accounts and test messages out of the GitHub upload.
