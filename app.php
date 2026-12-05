<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */
require_once __DIR__ . '/xml.php';
require_once __DIR__ . '/layout.php';

// Start the Session before HTML output. The browser cookie carries the session ID.
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();

// Escape text inserted into HTML, including XML data and form values.
function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Return a scalar field from GET or POST, or an empty string if it is missing.
function field_value($fields, $name) {
    if (isset($fields[$name]) && is_string($fields[$name])) {
        return $fields[$name];
    }
    return '';
}

// Return a per-session token for forms that submit data.
function form_token() {
    if (!isset($_SESSION['form_token'])) {
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['form_token'];
}

// Check that a POST contains the current session's token.
function valid_form_token() {
    return hash_equals(form_token(), field_value($_POST, 'form_token'));
}

// Redirect after a successful POST so refreshing does not submit it again.
function redirect_to($page) {
    header('Location: ' . $page, true, 303);
    exit;
}

