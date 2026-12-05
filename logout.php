<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */
require __DIR__ . '/includes/app.php';

// Accept sign-out only through a form belonging to the current session.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Sign out using the Omail page.');
}
if (!valid_form_token()) {
    http_response_code(403);
    exit('This form has expired. Return to Omail and try again.');
}

// Clear the session variables used for sign-in and form tokens.
$_SESSION = [];
redirect_to('index.php');

