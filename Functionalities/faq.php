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
page_start('Frequently asked questions', 'faq.php', '', false);
?>
<h1>Frequently asked questions</h1>
<section class="faq-entry" aria-labelledby="faq-reading">
    <h2 id="faq-reading">How do I read a message?</h2>
    <p>Open the <a href="./inbox.php">Inbox</a> and select a message. Choose Back to inbox to return to the list.</p>
</section>
<section class="faq-entry" aria-labelledby="faq-account">
    <h2 id="faq-account">Which email address do I use to register?</h2>
    <p>Use a Gmail address on the <a href="./register.php">registration page</a>. It will be used for password reset verification.</p>
</section>
<section class="faq-entry" aria-labelledby="faq-reset">
    <h2 id="faq-reset">Where can I reset my password?</h2>
    <p>From Sign in, choose <a href="./forgot-password.php">Forgot password?</a> to open the reset page.</p>
</section>
<section class="faq-entry" aria-labelledby="faq-contact">
    <h2 id="faq-contact">Where can I ask for help?</h2>
    <p>Use the <a href="./contact.php">contact form</a> to enter your name, email address, and question.</p>
</section>
<?php page_end(); ?>
