<?php
declare(strict_types=1);
require_once('../database/connection.db.php');
require_once('../database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: ../login_register/login.php');
}

$userId = $_GET['id_user'] ?? $session->getId();

$query = "SELECT * FROM Item WHERE id_seller = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($items as $item) {
    $query = "DELETE FROM ShoppingCart WHERE item_id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $item['id_item']);
    $stmt->execute();
}

foreach ($items as $item) {
    $query = "DELETE FROM WishlIST WHERE item_id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $item['id_item']);
    $stmt->execute();
}

$query = "DELETE FROM Item WHERE id_seller = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();

$query = "DELETE FROM User WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();

$session->logout();
header('Location: /templates/login_register/login.php');
