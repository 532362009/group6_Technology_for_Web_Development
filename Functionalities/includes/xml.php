<?php
/*
 * Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */
// Load the named local XML file and verify its expected root node.
function load_data_xml($file, $root) {
    $xml = @simplexml_load_file(__DIR__ . '/../data/' . $file, 'SimpleXMLElement', LIBXML_NONET);
    if ($xml === false || $xml->getName() !== $root) {
        throw new RuntimeException('The ' . $file . ' data file could not be read.');
    }
    return $xml;
}

// Read the message nodes from data/messages.xml for the homepage, inbox and detail.
function load_messages() {
    return load_data_xml('messages.xml', 'messages');
}

// Return the user node matching a normalized email in data/users.xml, or null.
function find_user($users, $email) {
    foreach ($users->user as $user) {
        if ((string) $user->email === $email) {
            return $user;
        }
    }
    return null;
}

// Add a user with username, email and passwordHash to data/users.xml.
// Return true on save and false if the email already exists.
function add_user($username, $email, $passwordHash) {
    $folder = __DIR__ . '/../data/';
    $lock = @fopen($folder . 'users.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('The account data file is unavailable.');
    }

    $temporary = false;
    try {
        // Keep the duplicate check and XML write within one lock.
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('The account data file is unavailable.');
        }
        $users = load_data_xml('users.xml', 'users');
        if (find_user($users, $email) !== null) {
            return false;
        }
        $user = $users->addChild('user');
        $user->addAttribute('id', bin2hex(random_bytes(8)));
        $user->addChild('username')[0] = $username;
        $user->addChild('email')[0] = $email;
        $user->addChild('passwordHash')[0] = $passwordHash;

        // Write to a temporary file before replacing the account data.
        $temporary = @tempnam($folder, 'users-');
        if ($temporary === false || !@$users->asXML($temporary) || !@rename($temporary, $folder . 'users.xml')) {
            throw new RuntimeException('The account could not be saved.');
        }
        $temporary = false;
        return true;
    } finally {
        if ($temporary !== false) {
            @unlink($temporary);
        }
        fclose($lock);
    }
}

