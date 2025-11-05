<?php

declare(strict_types = 1);
require_once dirname(__DIR__) . '/database/connection.db.php';
require_once dirname(__DIR__) . '/database/session.class.php';

$session = new Session();
$db = getDatabaseConnection();

$item_id = $_GET['id_item'];

$query = "SELECT * FROM Item WHERE id_item = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $item_id);
$stmt->execute();
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_FILES['item_photo']) && $_FILES['item_photo']['error'] == UPLOAD_ERR_OK) {
        $photo = $_FILES['item_photo']['name'];
        $photo_tmp = $_FILES['item_photo']['tmp_name'];
        move_uploaded_file($photo_tmp, '../img/profile_pics/' . $photo);
    } else {
        $photo = $item['photo'];
    }

    if (!empty($_POST['category'])) {
        $category = $_POST['category'];
    } else {
        $category = $item['category'];
    }

    if (!empty($_POST['price'])) {
        $price = floatval($_POST['price']);
    } else {
        $price = $item['price'];
    }

    if (!empty($_POST['name_'])) {
        $name = $_POST['name_'];
    } else {
        $name = $item['name_'];
    }

    if (!empty($_POST['condition'])) {
        $condition = $_POST['condition'];
    } else {
        $condition = $item['condition'];
    }

    if (!empty($_POST['year_item'])) {
        $year_item = intval($_POST['year_item']);
    } else {
        $year_item = $item['year_item'];
    }

    $query = "UPDATE Item SET photo = :photo, category = :category, price = :price, name_ = :name_, condition = :condition, year_item = :year_item WHERE id_item = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':photo', $photo);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':name_', $name);
    $stmt->bindParam(':condition', $condition);
    $stmt->bindParam(':year_item', $year_item);
    $stmt->bindParam(':id', $item_id);
    $stmt->execute();

    header('Location: /templates/user/profile.php');
    exit();
}