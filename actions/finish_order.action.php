<?php

declare(strict_types = 1);
require_once(dirname(__DIR__).'/database/connection.db.php');
require_once(dirname(__DIR__).'/database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();
$buying_user = $session->getId();

$query = "SELECT * FROM ShoppingCart WHERE user_id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $buying_user);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "DELETE FROM ShoppingCart WHERE user_id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $buying_user);
$stmt->execute();

foreach ($items as $item){
    $query = "UPDATE Item SET sold = 1 WHERE id_item = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $item['item_id']);
    $stmt->execute();
}

header("location: /templates/main_page/index.php");