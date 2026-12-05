<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */

// Take an email field and return the normalized address used to look up XML accounts.
function normalize_email($email) {
    return strtolower(trim($email));
}

// Take an address and return whether it uses a standard email format.
function valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Take a normalized address and return whether it uses the Gmail domain.
function valid_gmail($email) {
    return valid_email($email) && substr($email, -10) === '@gmail.com';
}

// Return whether the given text is nonblank, within the character limit and safe in XML.
function valid_xml_text($text, $maxLength) {
    if (preg_match('/\A.{1,' . $maxLength . '}\z/us', $text) !== 1 || preg_match('/\S/u', $text) !== 1) {
        return false;
    }
    // XML allows tabs and line breaks but rejects these control characters.
    return preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x{FFFE}\x{FFFF}]/u', $text) === 0;
}

// Take a trimmed username and return whether it follows the registration rules.
function valid_username($username) {
    return preg_match('/^[A-Za-z0-9_]{3,30}$/D', $username) === 1;
}

// Take a password and return whether it meets the length and complexity rules.
function valid_password($password) {
    // The UTF-8 pattern counts characters. The hash also has a 72-byte limit.
    if (!preg_match('/\A.{8,}\z/us', $password) || strlen($password) > 72 || strpos($password, "\0") !== false) {
        return false;
    }

    $hasUppercase = preg_match('/[A-Z]/', $password);
    $hasLowercase = preg_match('/[a-z]/', $password);
    $hasDigit = preg_match('/[0-9]/', $password);
    return $hasUppercase && $hasLowercase && $hasDigit;
}
