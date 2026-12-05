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
require __DIR__ . '/includes/mail.php';

$error = '';
$email = '';
$action = '';
$now = time();
$reset = $_SESSION['password_reset'] ?? null;

// Expire both the code and permission to change the password after 10 minutes.
if ($reset !== null && $reset['expires'] <= $now) {
    unset($_SESSION['password_reset']);
    $reset = null;
    $error = 'Your code has expired. Request a new code.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = field_value($_POST, 'action');
    if (!valid_form_token()) {
        http_response_code(403);
        $error = 'This form has expired. Please submit it again.';
    } elseif ($action === 'send') {
        // Send a code only to a registered Gmail address. Preserve the same response for unknown addresses.
        $config = null;
        $email = normalize_email(field_value($_POST, 'email'));
        $lastRequest = $_SESSION['reset_last_request'] ?? 0;
        if (!valid_gmail($email)) {
            $error = 'Enter a valid Gmail address.';
        } elseif ($now - $lastRequest < 60) {
            $error = 'Wait at least one minute before requesting another code.';
        } else {
            try {
                $config = reset_mail_config();
            } catch (RuntimeException $exception) {
                http_response_code(503);
                $error = $exception->getMessage();
            }
        }

        if ($config !== null) {
            try {
                $previousHash = reserve_password_reset($email, $now);
                $_SESSION['reset_last_request'] = $now;
                $code = (string) random_int(100000, 999999);
                if ($previousHash !== '' && !send_reset_code($config, $email, $code)) {
                    $previousHash = '';
                }
                $_SESSION['password_reset'] = [
                    'email' => $email,
                    'previous_hash' => $previousHash,
                    'code' => $code,
                    'expires' => time() + 600,
                    'attempts' => 0,
                    'verified' => false
                ];
                redirect_to('forgot-password.php');
            } catch (RuntimeException $exception) {
                http_response_code(503);
                error_log('Omail reset data: ' . $exception->getMessage());
                $error = 'Password reset storage is unavailable. Check that the data folder is writable and users.xml is valid.';
            }
        }
    } elseif ($action === 'verify' && $reset !== null && !$reset['verified']) {
        // Check the submitted code against this session and allow at most five incorrect attempts.
        $code = trim(field_value($_POST, 'code'));
        if ($reset['previous_hash'] !== '' && hash_equals($reset['code'], $code)) {
            $_SESSION['password_reset']['verified'] = true;
            unset($_SESSION['password_reset']['code']);
            redirect_to('forgot-password.php');
        }

        $_SESSION['password_reset']['attempts']++;
        $error = 'The verification code is incorrect.';
        if ($_SESSION['password_reset']['attempts'] >= 5) {
            unset($_SESSION['password_reset']);
            $error = 'Too many incorrect attempts. Request a new code.';
        }
    } elseif ($action === 'change' && $reset !== null && $reset['verified']) {
        // Update only the account verified in this session, using the registration password rules.
        $password = field_value($_POST, 'password');
        $confirmation = field_value($_POST, 'confirm-password');
        if (!valid_password($password)) {
            $error = 'Use at least 8 characters and at most 72 bytes, with an uppercase letter, a lowercase letter and a digit.';
        } elseif ($password !== $confirmation) {
            $error = 'The two passwords must match.';
        } else {
            try {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $changed = change_user_password($reset['email'], $reset['previous_hash'], $newHash);
                unset($_SESSION['password_reset']);
                if ($changed) {
                    $_SESSION['password_changed'] = true;
                    redirect_to('login.php');
                }
                $error = 'This reset request is no longer valid. Request a new code.';
            } catch (RuntimeException $exception) {
                http_response_code(503);
                $error = 'Your password could not be changed. Please try again later.';
            }
        }
    } elseif ($error === '') {
        $error = 'Request and verify a code before changing your password.';
    }
}

// Select the form to display. The server still checks the session when it receives a POST.
$reset = $_SESSION['password_reset'] ?? null;
$step = 'send';
if ($reset !== null && $action !== 'send' && !isset($_GET['request'])) {
    $step = 'verify';
    if ($reset['verified']) {
        $step = 'change';
    }
}

page_start('Reset password', 'login.php', '', true);
?>
<h1>Reset password</h1>
<form class="preview-form" method="post" action="./forgot-password.php" data-server>
    <input type="hidden" name="form_token" value="<?= h(form_token()) ?>">
    <input type="hidden" name="action" value="<?= h($step) ?>">
    <p class="form-status<?= $error !== '' ? ' is-error' : '' ?>" role="status" aria-live="polite"><?= h($error) ?></p>
    <?php if ($step === 'send'): ?>
    <p class="form-intro">Enter the Gmail address you used to register.</p>
    <div class="form-field">
        <label for="reset-email">Registered Gmail address</label>
        <input class="form-control" id="reset-email" name="email" type="email" autocomplete="email"
               placeholder="name@gmail.com" value="<?= h($email) ?>" data-gmail required>
    </div>
    <button class="btn form-action" type="submit">Send verification code</button>
    <?php elseif ($step === 'verify'): ?>
    <p class="form-intro">If that Gmail address is registered, check your inbox or Spam for a six-digit code. The code expires after 10 minutes.</p>
    <div class="form-field">
        <label for="reset-code">Verification code</label>
        <input class="form-control" id="reset-code" name="code" type="text"
               inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required>
    </div>
    <button class="btn form-action" type="submit">Verify code</button>
    <?php else: ?>
    <p class="form-intro">Code verified. Choose a new password for your Omail account.</p>
    <div class="form-field">
        <label for="reset-password">New password</label>
        <input class="form-control" id="reset-password" name="password" type="password"
               autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="reset-password-hint"
               data-password-rules required>
        <small id="reset-password-hint" class="field-hint">Use at least 8 characters, with an uppercase letter, a lowercase letter and a digit.</small>
    </div>
    <div class="form-field">
        <label for="reset-confirm">Confirm new password</label>
        <input class="form-control" id="reset-confirm" name="confirm-password" type="password"
               autocomplete="new-password" minlength="8" required>
    </div>
    <button class="btn form-action" type="submit">Change password</button>
    <?php endif; ?>
</form>
<div class="page-links">
    <?php if ($step !== 'send'): ?>
    <a href="./forgot-password.php?request=1">Request a new code</a>
    <?php endif; ?>
    <a href="./login.php">Back to sign in</a>
</div>
<?php page_end(); ?>
