<?php

declare(strict_types = 1);
require_once(dirname(__DIR__).'/database/user.class.php');
require_once(dirname(__DIR__).'/database/connection.db.php');

$db = getDatabaseConnection();

try {

    $name = $_POST['name'];
    $user_name = $_POST['user_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $isAdmin = 0;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        header('Location: /../templates/login_register/register.php');
        exit();
    }

    if ($password !== $confirm_password) {
        echo "Passwords do not match";
        header('Location: /../templates/login_register/register.php');
        exit();
    }

    $profile_image = '';
    if (isset($_FILES['profile_image'])) {
        $profile_image = $_FILES['profile_image']['name'];
        $profile_image_tmp = $_FILES['profile_image']['tmp_name'];
        move_uploaded_file($profile_image_tmp, '../img/profile_pics/' . $profile_image);
    }

    $checkEmail = User::getUserWithEmail($db, $email);
    $checkUsername = User::getUserWithUsername($db, $user_name);

    if (!$checkEmail && !$checkUsername) {

        if ($email == 'lucasbranquinhoalf@gmail.com') {
            $isAdmin = true;
        } else {
            $isAdmin = false;
        }

        $user = User::createUser($db, $name, $user_name, $email, password_hash($password, PASSWORD_DEFAULT), $profile_image, $isAdmin);

        header('Location: /../templates/login_register/login.php?register=success');
    } else{
        header('Location: /../templates/login_register/login.php$register=failed');
    }
    exit();

} catch (PDOException $e) {
    if ($e->getCode() == '23000') {
        echo "Error: Username already exists. Please choose a different username.";
    } else {
        echo "An error occurred: " . $e->getMessage();
        header('Location: ' . $_SERVER['HTTP_REFERER']);

}
}
