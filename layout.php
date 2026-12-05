<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */
// Output the shared header for the title, active link and search text.
// Load forms.js only when the page needs form validation.
function page_start($title, $active, $search = '', $useForms = false) {
    $links = [
        'index.php' => 'Home',
        'inbox.php' => 'Inbox',
        'faq.php' => 'FAQ',
        'contact.php' => 'Contact'
    ];
    if (!isset($_SESSION['username'])) {
        $links['login.php'] = 'Sign in';
    }
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | Omail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">
    <link rel="icon" type="image/png" href="./img/omail-mark.png">
    <link rel="stylesheet" href="./css/style.css">
    <?php if ($useForms): ?>
    <script src="./js/forms.js" defer></script>
    <?php endif; ?>
</head>
<body>
    <!-- Site header includes keyword search and the current session controls. -->
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="./index.php"><span class="brand-mark" aria-hidden="true">O</span><span>Omail</span></a>
            <form class="header-search" method="get" action="./inbox.php" role="search">
                <input class="form-control message-search" type="search" name="q" maxlength="100"
                       aria-label="Search messages" placeholder="Search messages" value="<?= h($search) ?>">
                <button class="btn back-link" type="submit">Search</button>
            </form>
            <?php if (isset($_SESSION['username'])): ?>
            <form class="session-controls" method="post" action="./logout.php">
                <span>Signed in as <?= h($_SESSION['username']) ?></span>
                <input type="hidden" name="form_token" value="<?= h(form_token()) ?>">
                <button class="btn back-link" type="submit">Sign out</button>
            </form>
            <?php endif; ?>
        </div>
    </header>
    <div class="workspace">
        <nav class="site-navigation" aria-label="Primary">
            <ul>
                <?php foreach ($links as $page => $label): ?>
                <li><a href="./<?= h($page) ?>"<?= $active === $page ? ' aria-current="page"' : '' ?>><?= h($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <main class="mail-panel">
    <?php
}

// Close the main area opened by page_start.
function page_end() {
    ?>
        </main>
    </div>
</body>
</html>
    <?php
}

// Output a preview card from a message node in data/messages.xml.
// Pass the node's id attribute to message.php.
function message_card($message) {
    $sender = (string) $message->sender;
    $initial = preg_match('/^[A-Za-z0-9]/', $sender) ? strtoupper(substr($sender, 0, 1)) : '@';
    ?>
    <li>
        <a class="message-card message-link" href="./message.php?id=<?= h(rawurlencode((string) $message['id'])) ?>">
            <span class="message-avatar" aria-hidden="true"><?= h($initial) ?></span>
            <div class="message-copy">
                <div class="message-meta">
                    <span><?= h($sender) ?></span>
                    <time datetime="<?= h($message->date) ?>"><?= h($message->date) ?></time>
                </div>
                <h2><?= h($message->subject) ?></h2>
                <p><?= h($message->preview) ?></p>
            </div>
            <span class="message-arrow" aria-hidden="true">›</span>
        </a>
    </li>
    <?php
}

