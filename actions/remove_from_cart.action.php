<?php


declare(strict_types=1);
require_once(dirname(__DIR__) . '/database/session.class.php');
require_once(dirname(__DIR__) . '/database/user.class.php');
require_once(dirname(__DIR__) . '/database/connection.db.php');

$session = new Session();
$db = getDatabaseConnection();


$id_user = $session->getId();
$id_item = (int)$_GET['id_item'];

$query = "DELETE FROM ShoppingCart WHERE user_id = :id_user AND item_id = :id_item";
$stmt = $db->prepare($query);
$stmt->bindParam(':id_user', $id_user);
$stmt->bindParam(':id_item', $id_item);
$stmt->execute();

header("Location: /templates/item/item.php?id_item=$id_item");