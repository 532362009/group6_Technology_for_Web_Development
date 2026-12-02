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
page_start('Contact', 'contact.php', '', true);
?>
<h1>Contact</h1>
<p class="form-intro">Use this form to prepare a question for the Omail team.</p>
<form class="preview-form" method="post"
      data-preview="Form checked. Message delivery will be available when the server is connected.">
    <div class="form-field">
        <label for="contact-name">Name</label>
        <input class="form-control" id="contact-name" name="name" type="text" autocomplete="name" required>
    </div>
    <div class="form-field">
        <label for="contact-email">Email address</label>
        <input class="form-control" id="contact-email" name="email" type="email" autocomplete="email" required>
    </div>
    <div class="form-field">
        <label for="contact-message">Message</label>
        <textarea class="form-control" id="contact-message" name="message" rows="5" required></textarea>
    </div>
    <button class="btn form-action" type="submit" disabled>Check contact form</button>
    <p class="form-status" role="status" aria-live="polite"></p>
</form>
<div class="page-links">
    <a href="./faq.php">Read the FAQ</a>
</div>
<?php page_end(); ?>
