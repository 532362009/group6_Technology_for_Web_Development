<?php
/*
 * Group 6 | Final Project Part II | 2026-12-03
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * WONG WA YEUNG (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';
require __DIR__ . '/includes/validation.php';

if (isset($_SESSION['username'])) {
    redirect_to('inbox.php');
}
$email = '';
$error = '';
$registered = !empty($_SESSION['registered']);
$passwordChanged = !empty($_SESSION['password_changed']);
unset($_SESSION['registered']);
unset($_SESSION['password_changed']);

// Verify the password against the matching user node in data/users.xml.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = normalize_email(field_value($_POST, 'email'));
    $password = field_value($_POST, 'password');
    if (!valid_form_token()) {
        http_response_code(403);
        $error = 'This form has expired. Please submit it again.';
    } elseif (!valid_email($email) || $password === '') {
        $error = 'Enter a valid email address and your password.';
    } else {
        try {
            $user = find_user(load_data_xml('users.xml', 'users'), $email);
            if ($user === null || !password_verify($password, (string) $user->passwordHash)) {
                $error = 'The email address or password is incorrect.';
            } else {
                if (!session_regenerate_id(true)) {
                    throw new RuntimeException('A sign-in session could not be started.');
                }
                $_SESSION = ['username' => (string) $user->username];
                redirect_to('inbox.php');
            }
        } catch (RuntimeException $exception) {
            http_response_code(500);
            $error = 'Sign-in is temporarily unavailable.';
        }
    }
}
page_start('Sign in', 'login.php', '', true);
?>
<h1>Sign in</h1>
<?php if ($registered): ?>
    <p role="status">Your account was created. Sign in to continue.</p>
<?php elseif ($passwordChanged): ?>
    <p role="status">Your password has been changed. Sign in with your new password.</p>
<?php endif; ?>
<form class="preview-form" method="post" action="./login.php" data-server>
    <input type="hidden" name="form_token" value="<?= h(form_token()) ?>">
    <p class="form-status<?= $error !== '' ? ' is-error' : '' ?>" role="status" aria-live="polite"><?= h($error) ?></p>
    <div class="form-field">
        <label for="login-email">Email address</label>
        <input class="form-control" id="login-email" name="email" type="email" autocomplete="username"
               value="<?= h($email) ?>" required>
    </div>
    <div class="form-field">
        <label for="login-password">Password</label>
        <input class="form-control" id="login-password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="btn form-action" type="submit">Sign in</button>
</form>
<div class="page-links">
    <a href="./register.php">Create an account</a>
    <a href="./forgot-password.php">Forgot password?</a>
</div>
<?php page_end(); ?>

