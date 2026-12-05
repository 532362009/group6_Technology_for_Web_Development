<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * WONG WA YEUNG (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';

// Read the requested id from the URL and find its message node in data/messages.xml.
$id = trim(field_value($_GET, 'id'));
$selected = null;
$dataError = '';
try {
    foreach (load_messages()->message as $message) {
        if ((string) $message['id'] === $id) {
            $selected = $message;
            break;
        }
    }
    if ($selected === null) {
        http_response_code(404);
        $dataError = 'The requested message could not be found.';
    }
} catch (RuntimeException $error) {
    http_response_code(500);
    $dataError = 'Messages are currently unavailable.';
}
page_start($selected === null ? 'Message' : (string) $selected->subject, 'inbox.php');
?>
<a class="btn btn-sm back-link" href="./inbox.php">Back to inbox</a>
<?php if ($dataError !== ''): ?>
    <h1>Message</h1>
    <p role="alert"><?= h($dataError) ?></p>
<?php else: ?>
    <article aria-labelledby="message-subject">
        <h1 id="message-subject"><?= h($selected->subject) ?></h1>
        <div class="message-meta">
            <span><strong>From:</strong> <?= h($selected->sender) ?></span>
            <time datetime="<?= h($selected->date) ?>"><?= h($selected->date) ?></time>
        </div>
        <div class="message-body">
            <?php foreach ($selected->body->paragraph as $paragraph): ?>
                <p><?= h($paragraph) ?></p>
            <?php endforeach; ?>
        </div>
    </article>
<?php endif; ?>
<?php page_end(); ?>

