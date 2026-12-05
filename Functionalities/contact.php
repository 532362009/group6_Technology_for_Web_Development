<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * WONG WA YEUNG (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';
require __DIR__ . '/includes/validation.php';

// Validate the submitted fields and save them in data/contacts.xml.
$name = '';
$email = '';
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(field_value($_POST, 'name'));
    $email = trim(field_value($_POST, 'email'));
    $message = trim(field_value($_POST, 'message'));

    if (!valid_form_token()) {
        http_response_code(403);
        $error = 'This form has expired. Please submit it again.';
    } elseif (!valid_xml_text($name, 100)) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif (!valid_email($email) || !valid_xml_text($email, 254)) {
        $error = 'Enter a valid email address.';
    } elseif (!valid_xml_text($message, 2000)) {
        $error = 'Enter a message of up to 2000 characters.';
    } else {
        try {
            add_contact($name, $email, $message);
            $_SESSION['contact_saved'] = true;
            redirect_to('contact.php');
        } catch (RuntimeException $exception) {
            http_response_code(500);
            $error = 'Your message could not be saved. Please try again later.';
        }
    }
}

// Show confirmation once after the redirect, so refreshing does not resubmit the form.
$feedback = $error;
if (!empty($_SESSION['contact_saved'])) {
    $feedback = 'Your message has been saved. Thank you for contacting Omail.';
    unset($_SESSION['contact_saved']);
}
page_start('Contact', 'contact.php', '', true);
?>
<h1>Contact</h1>
<p class="form-intro">Send a question or feedback to the Omail team.</p>
<form class="preview-form" method="post" action="./contact.php" data-server>
    <input type="hidden" name="form_token" value="<?= h(form_token()) ?>">
    <p class="form-status<?= $error !== '' ? ' is-error' : '' ?>" role="status" aria-live="polite"><?= h($feedback) ?></p>
    <div class="form-field">
        <label for="contact-name">Name</label>
        <input class="form-control" id="contact-name" name="name" type="text" autocomplete="name"
               maxlength="100" value="<?= h($name) ?>" required>
    </div>
    <div class="form-field">
        <label for="contact-email">Email address</label>
        <input class="form-control" id="contact-email" name="email" type="email" autocomplete="email"
               value="<?= h($email) ?>" required>
    </div>
    <div class="form-field">
        <label for="contact-message">Message</label>
        <textarea class="form-control" id="contact-message" name="message" rows="5"
                  maxlength="2000" required><?= h($message) ?></textarea>
    </div>
    <button class="btn form-action" type="submit">Send message</button>
</form>
<div class="page-links">
    <a href="./faq.php">Read the FAQ</a>
</div>
<?php page_end(); ?>
