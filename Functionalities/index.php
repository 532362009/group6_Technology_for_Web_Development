<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';

// Load the most recent message nodes from data/messages.xml for the homepage.
$messages = [];
$dataError = '';
try {
    foreach (load_messages()->message as $message) {
        $messages[] = $message;
        if (count($messages) === 3) {
            break;
        }
    }
} catch (RuntimeException $error) {
    http_response_code(500);
    $dataError = 'Messages are currently unavailable.';
}
page_start('Home', 'index.php');
?>
<div class="mail-heading">
    <h1>Recent messages</h1>
    <a class="btn primary-link" href="./inbox.php">Open inbox</a>
</div>
<?php if ($dataError !== ''): ?>
    <p role="alert"><?= h($dataError) ?></p>
<?php elseif (!$messages): ?>
    <p>There are no messages yet.</p>
<?php else: ?>
    <ul class="inbox-list" aria-label="Recent messages">
        <?php foreach ($messages as $message) {
            message_card($message);
        } ?>
    </ul>
<?php endif; ?>
<?php page_end(); ?>

