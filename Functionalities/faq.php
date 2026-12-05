<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * WONG WA YEUNG (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';

// Read the FAQ entries and their link text from data/faq.xml.
$dataError = '';
try {
    $faqs = load_data_xml('faq.xml', 'faqs');
} catch (RuntimeException $exception) {
    http_response_code(500);
    $dataError = 'The frequently asked questions are currently unavailable.';
}
page_start('Frequently asked questions', 'faq.php', '', false);
?>
<h1>Frequently asked questions</h1>
<?php if ($dataError !== ''): ?>
    <p role="alert"><?= h($dataError) ?></p>
<?php else: ?>
    <?php foreach ($faqs->faq as $faq): ?>
    <section class="faq-entry" aria-labelledby="faq-<?= h($faq['id']) ?>">
        <h2 id="faq-<?= h($faq['id']) ?>"><?= h($faq->question) ?></h2>
        <p><?= h($faq->answer->before) ?><a href="./<?= h($faq->answer->link['page']) ?>"><?= h($faq->answer->link) ?></a><?= h($faq->answer->after) ?></p>
    </section>
    <?php endforeach; ?>
<?php endif; ?>
<?php page_end(); ?>
