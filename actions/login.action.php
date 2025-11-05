<?php

declare(strict_types = 1);
require_once(dirname(__DIR__).'/database/connection.db.php');
require_once(dirname(__DIR__).'/database/user.class.php');
require_once(dirname(__DIR__).'/database/session.class.php');

$session = new Session();

$db = getDatabaseConnection();

$user = User::getUserWithPassword($db, $_POST['email'], $_POST['password']);

if($user){
    $session->setId($user['id_user']);
    $session->setName($user['name']);
    $session->addMessage('success', 'Login successful!');
    header('Location: /templates/main_page/index.php');
} else {
    $session->addMessage('error', 'Wrong email or password!');
    header('Location: /templates/login_register/login.php');
}
