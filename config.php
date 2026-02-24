<?php
session_start();
 
define('USERS_FILE', __DIR__ . '/data/users.json');
 
function getUsers() {
    if (!file_exists(USERS_FILE)) return [];
    return json_decode(file_get_contents(USERS_FILE), true) ?? [];
}
 
function saveUsers($users) {
    // Create the data/ folder if it doesn't exist yet
    $dir = dirname(USERS_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT));
}
 