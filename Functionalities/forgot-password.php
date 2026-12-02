<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';

// Render this Part I section within the shared Omail layout.
page_start('Reset password', 'login.php', '', true);
?>
<h1>Reset password</h1>
<p class="form-intro">Preview the fields for email verification and password reset.</p>
<form class="preview-form" method="post"
      data-preview="Form checked. Email verification and password reset are pending the server connection.">
    <div class="form-field">
        <label for="reset-email">Registered Gmail address</label>
        <input class="form-control" id="reset-email" name="email" type="email" autocomplete="email"
               placeholder="name@gmail.com" data-gmail required>
    </div>
    <div class="form-field">
        <label for="reset-code">Verification code</label>
        <input class="form-control" id="reset-code" name="code" type="text"
               inputmode="numeric" autocomplete="one-time-code" required>
    </div>
    <div class="form-field">
        <label for="reset-password">New password</label>
        <input class="form-control" id="reset-password" name="password" type="password"
               autocomplete="new-password" minlength="8" aria-describedby="reset-password-hint" required>
        <small id="reset-password-hint" class="field-hint">Use at least 8 characters.</small>
    </div>
    <div class="form-field">
        <label for="reset-confirm">Confirm new password</label>
        <input class="form-control" id="reset-confirm" name="confirm-password" type="password"
               autocomplete="new-password" minlength="8" required>
    </div>
    <button class="btn form-action" type="submit" disabled>Check reset form</button>
    <p class="form-status" role="status" aria-live="polite"></p>
</form>
<div class="page-links">
    <a href="./login.php">Back to sign in</a>
</div>
<?php page_end(); ?>
