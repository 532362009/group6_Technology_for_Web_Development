<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';
require __DIR__ . '/includes/validation.php';

if (isset($_SESSION['username'])) {
    redirect_to('inbox.php');
}

// Validate the form before adding an account and its password hash to data/users.xml.
$username = '';
$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(field_value($_POST, 'username'));
    $email = normalize_email(field_value($_POST, 'email'));
    $password = field_value($_POST, 'password');
    $confirmation = field_value($_POST, 'confirm-password');

    if (!valid_form_token()) {
        http_response_code(403);
        $error = 'This form has expired. Please submit it again.';
    } elseif (!valid_username($username)) {
        $error = 'Use 3 to 30 letters, digits or underscores for your username.';
    } elseif (!valid_gmail($email)) {
        $error = 'Enter a valid Gmail address.';
    } elseif (!valid_password($password)) {
        $error = 'Use at least 8 characters and at most 72 bytes, with an uppercase letter, a lowercase letter and a digit.';
    } elseif ($password !== $confirmation) {
        $error = 'The two passwords must match.';
    } else {
        try {
            if (!add_user($username, $email, password_hash($password, PASSWORD_DEFAULT))) {
                $error = 'An account already uses that email address.';
            } else {
                $_SESSION['registered'] = true;
                redirect_to('login.php');
            }
        } catch (RuntimeException $exception) {
            http_response_code(500);
            $error = 'Registration is temporarily unavailable.';
        }
    }
}
page_start('Create an account', 'login.php', '', true);
?>
<h1>Create an account</h1>
<form class="preview-form" method="post" action="./register.php" data-server>
    <input type="hidden" name="form_token" value="<?= h(form_token()) ?>">
    <p class="form-status<?= $error !== '' ? ' is-error' : '' ?>" role="status" aria-live="polite"><?= h($error) ?></p>
    <div class="form-field">
        <label for="register-username">Username</label>
        <input class="form-control" id="register-username" name="username" autocomplete="nickname"
               minlength="3" maxlength="30" pattern="[A-Za-z0-9_]{3,30}" aria-describedby="username-hint"
               value="<?= h($username) ?>" required>
        <small id="username-hint" class="field-hint">Use 3 to 30 letters, digits or underscores.</small>
    </div>
    <div class="form-field">
        <label for="register-email">Gmail address</label>
        <input class="form-control" id="register-email" name="email" type="email" autocomplete="email"
               placeholder="name@gmail.com" data-gmail value="<?= h($email) ?>" required>
    </div>
    <div class="form-field">
        <label for="register-password">Password</label>
        <input class="form-control" id="register-password" name="password" type="password"
               autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="register-password-hint"
               data-password-rules required>
        <small id="register-password-hint" class="field-hint">Use 8 or more characters and at most 72 bytes, with an uppercase letter, a lowercase letter and a digit.</small>
    </div>
    <div class="form-field">
        <label for="register-confirm">Confirm password</label>
        <input class="form-control" id="register-confirm" name="confirm-password" type="password"
               autocomplete="new-password" required>
    </div>
    <button class="btn form-action" type="submit">Create account</button>
</form>
<div class="page-links"><a href="./login.php">Back to sign in</a></div>
<?php page_end(); ?>

