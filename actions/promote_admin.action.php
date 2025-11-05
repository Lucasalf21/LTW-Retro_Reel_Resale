<?php

declare(strict_types = 1);
require_once('../database/connection.db.php');
require_once('../database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: ../login_register/login.php');
}

$userId = $_GET['id_user'] ?? $session->getId();

$query = "SELECT * FROM User WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user['isAdmin']) {
    header('Location: ../main_page/index.php');
}

$query = "UPDATE User SET isAdmin = 1 WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();

header('Location: /templates/user/profile.php?id_user=' . $userId);