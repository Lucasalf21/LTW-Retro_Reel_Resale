<?php

declare(strict_types = 1);
require_once(dirname(__DIR__) . '/database/connection.db.php');
require_once(dirname(__DIR__) . '/database/item.class.php');
require_once(dirname(__DIR__) . '/database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $photo = 'default.jpg';
    if (isset($_FILES['item_photo'])) {
        $photo = $_FILES['item_photo']['name'];
        $photo_tmp = $_FILES['item_photo']['tmp_name'];
        move_uploaded_file($photo_tmp, '../img/items/' . $photo);
    }

    $name_ = $_POST['name_'];
    $price = floatval($_POST['price']);
    $condition = $_POST['condition'];
    $year_item = intval($_POST['year_item']);
    $id_seller = $session->getId();
    $category = $_POST['category'];


    if(Item::createItem($db, $name_, $price, $condition, $year_item, $photo, $id_seller, $category)){
        header('Location: ../templates/main_page/index.php');
    } else {
        die("Failed to submit your item.");
    }
}