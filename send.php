<?php

require 'config.php';

if (!isset($_POST['username']) || trim($_POST['username']) === '' || !isset($_POST['message']) || trim($_POST['message']) === '') {
    http_response_code(400);
    exit();
}

$username = $_POST['username'];
$message = $_POST['message'];

// insert data
$inserted = $database->insert('messages', [
    'username' => $username,
    'message' => $message
]);

if (!$inserted) {
    http_response_code(500);
    exit();
}

// send to pusher
$pusher->trigger('chat', 'message', ['username' => $username, 'message' => $message]);