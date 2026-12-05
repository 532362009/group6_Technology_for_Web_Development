<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * WONG WA YEUNG (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';

// Search the message nodes in data/messages.xml by sender, subject, preview and body.
$search = trim(field_value($_GET, 'q'));
$searchText = strtolower($search);
$matches = [];
$dataError = '';
try {
    foreach (load_messages()->message as $message) {
        $keywords = (string) $message->sender . ' ' . (string) $message->subject . ' ' . (string) $message->preview;
        foreach ($message->body->paragraph as $paragraph) {
            $keywords .= ' ' . (string) $paragraph;
        }
        if ($searchText === '' || strpos(strtolower($keywords), $searchText) !== false) {
            $matches[] = $message;
        }
    }
} catch (RuntimeException $error) {
    http_response_code(500);
    $dataError = 'Messages are currently unavailable.';
}
page_start('Inbox', 'inbox.php', $search);
?>
<div class="mail-heading">
    <h1>Inbox</h1>
    <?php if ($dataError === ''): ?>
        <span class="mail-count"><?= count($matches) ?> <?= count($matches) === 1 ? 'message' : 'messages' ?></span>
    <?php endif; ?>
</div>
<?php if ($search !== ''): ?>
    <p>Search results for <strong><?= h($search) ?></strong> · <a href="./inbox.php">Clear search</a></p>
<?php endif; ?>
<?php if ($dataError !== ''): ?>
    <p role="alert"><?= h($dataError) ?></p>
<?php elseif (!$matches): ?>
    <p><?= $search === '' ? 'There are no messages yet.' : 'No messages match your search.' ?></p>
<?php else: ?>
    <ul class="inbox-list" aria-label="Messages">
        <?php foreach ($matches as $message) {
            message_card($message);
        } ?>
    </ul>
<?php endif; ?>
<?php page_end(); ?>

