<?php

declare(strict_types = 1);
require_once('../database/connection.db.php');
require_once('../database/session.class.php');
require_once('../database/chat.class.php');

$session = new Session();
$db = getDatabaseConnection();

$chat_id = $_POST['chat_id'];
$content = $_POST['content'];
$sender_id = $session->getId();

Chat::sendMessage($db, (int)$chat_id, (int)$sender_id, $content);

http_response_code(200);
header("location: ../templates/item/item.php?id_item=$chat_id");
exit();