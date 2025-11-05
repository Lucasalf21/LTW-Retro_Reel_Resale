<?php

declare(strict_types = 1);
require_once('../database/connection.db.php');
require_once('../database/chat.class.php');

$db = getDatabaseConnection();
$chat_id = $_GET['chat_id'];

$messages = Chat::getMessages($db, (int)$chat_id);
foreach ($messages as $message){
    echo '<p>' . htmlspecialchars($message['content']) . '</p>';
}