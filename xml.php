<?php
/*
 * Group 6 | Final Project Part II | 2026-12-03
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

// Take an XML file's base name and return its lock for the entire read and write.
function lock_data_file($name) {
    $lock = @fopen(__DIR__ . '/../data/' . $name . '.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('The data file is unavailable.');
    }
    if (!flock($lock, LOCK_EX)) {
        fclose($lock);
        throw new RuntimeException('The data file is unavailable.');
    }
    return $lock;
}

// Save the given XML document (users or contacts) in data/ or throw if it cannot be saved.
function save_data_xml($xml, $name) {
    $folder = __DIR__ . '/../data/';
    $temporary = @tempnam($folder, $name . '-');
    if ($temporary === false) {
        throw new RuntimeException('The data file could not be saved.');
    }
    try {
        // Replace the original only after PHP has written the whole new document.
        if (!@$xml->asXML($temporary) || !@rename($temporary, $folder . $name . '.xml')) {
            throw new RuntimeException('The data file could not be saved.');
        }
        $temporary = false;
    } finally {
        if ($temporary !== false) {
            @unlink($temporary);
        }
    }
}

// Add a user with username, email and passwordHash to data/users.xml.
// Return true on save and false if the email already exists.
function add_user($username, $email, $passwordHash) {
    $lock = lock_data_file('users');
    try {
        $users = load_data_xml('users.xml', 'users');
        if (find_user($users, $email) !== null) {
            return false;
        }
        $user = $users->addChild('user');
        $user->addAttribute('id', bin2hex(random_bytes(8)));
        $user->addChild('username')[0] = $username;
        $user->addChild('email')[0] = $email;
        $user->addChild('passwordHash')[0] = $passwordHash;

        save_data_xml($users, 'users');
        return true;
    } finally {
        fclose($lock);
    }
}

// Reserve one email per minute for this account in data/users.xml.
// Return the current passwordHash or an empty string if a code cannot be requested.
function reserve_password_reset($email, $now) {
    $lock = lock_data_file('users');
    try {
        $users = load_data_xml('users.xml', 'users');
        $user = find_user($users, $email);
        if ($user === null || (int) $user->resetRequestedAt > $now - 60) {
            return '';
        }

        $user->resetRequestedAt = (string) $now;
        save_data_xml($users, 'users');
        return (string) $user->passwordHash;
    } finally {
        fclose($lock);
    }
}

// Update passwordHash for this email in data/users.xml if the verified account is still current.
// Return false if another request already changed the password or the account was removed.
function change_user_password($email, $previousHash, $newHash) {
    $lock = lock_data_file('users');
    try {
        $users = load_data_xml('users.xml', 'users');
        $user = find_user($users, $email);
        if ($user === null || (string) $user->passwordHash !== $previousHash) {
            return false;
        }

        $user->passwordHash = $newHash;
        save_data_xml($users, 'users');
        return true;
    } finally {
        fclose($lock);
    }
}

// Save validated form values under a contact node in data/contacts.xml.
// Return normally on success or report a storage error to the caller.
function add_contact($name, $email, $message) {
    $lock = lock_data_file('contacts');
    try {
        $contacts = load_data_xml('contacts.xml', 'contacts');
        $contact = $contacts->addChild('contact');
        $contact->addChild('name')[0] = $name;
        $contact->addChild('email')[0] = $email;
        $contact->addChild('message')[0] = $message;
        save_data_xml($contacts, 'contacts');
    } finally {
        fclose($lock);
    }
}

