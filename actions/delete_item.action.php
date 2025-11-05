<?php

declare(strict_types = 1);
require_once('../database/connection.db.php');
require_once('../database/item.class.php');
require_once('../database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (isset($_GET['id_item'])) {
    $item = Item::getItem($db, $_GET['id_item']);
} else {
    header('Location: /templates/main_page/index.php');
    exit();
}

$query = 'DELETE FROM Wishlist WHERE item_id = ?';
$stmt = $db->prepare($query);
$stmt->execute([$item['id_item']]);

$query = 'DELETE FROM ShoppingCart WHERE item_id = ?';
$stmt = $db->prepare($query);
$stmt->execute([$item['id_item']]);

$stmt = $db->prepare('DELETE FROM Item WHERE id_item = ?');
$stmt->execute([$item['id_item']]);

header('Location: /templates/main_page/index.php');
exit();