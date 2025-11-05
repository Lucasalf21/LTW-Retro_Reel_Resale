<?php
declare(strict_types = 1);
require_once(dirname(__DIR__) . '/database/connection.db.php');
require_once(dirname(__DIR__) . '/database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: ../../login.php');
}

$user_id = $session->getId();

$query = "SELECT * FROM User WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['name'])) {
        $name = $_POST['name'];
    } else {
        $name = $user['name'];
    }
    if (!empty($_POST['user_name'])) {
        $user_name = $_POST['user_name'];
    } else {
        $user_name = $user['user_name'];
    }
    if (!empty($_POST['email'])) {
        $email = $_POST['email'];
    } else {
        $email = $user['email'];
    }
    if (!empty($_POST['password']) && $_POST['password'] === $_POST['confirm_password']) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    } else {
        $password = $user['password'];
    }
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
        $profile_image = $_FILES['profile_image']['name'];
        $profile_image_tmp = $_FILES['profile_image']['tmp_name'];
        move_uploaded_file($profile_image_tmp, '../img/profile_pics/' . $profile_image);
    } else {
        $profile_image = $user['profile_image'];
    }

    $query = "UPDATE User SET name = :name, user_name = :user_name, email = :email, password = :password, profile_image = :profile_image WHERE id_user = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':user_name', $user_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':id', $user_id);
    $stmt->bindParam(':profile_image', $profile_image);
    $stmt->execute();

    header('Location: ../templates/user/profile.php');
}