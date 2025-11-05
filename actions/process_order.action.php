<?php

declare(strict_types = 1);
require_once(dirname(__DIR__).'/database/connection.db.php');
require_once(dirname(__DIR__).'/database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();
$buying_user = $session->getId();

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $address = $_POST['address'];

    $query = "INSERT INTO Order_ (client, address_) VALUES (:client, :address)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':client', $buying_user);
    $stmt->bindParam(':address', $address);
    $stmt->execute();

    header("location: /templates/item/order_proof.php?address=$address");
}

