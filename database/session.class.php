<?php

require_once 'connection.db.php';
require_once 'user.class.php';

class Session{
    private array $message;

    public function __construct(){
        session_start();

        $this->message= isset($_SESSION['message']) ? $_SESSION['message'] : array();
        unset($_SESSION['message']);
    }

    public function isLoggedIn() : bool {
        return isset($_SESSION['id_user']);
    }

    public function logOut(){
        session_destroy();
    }

    public function getId() : ?int {
        return isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;
    }

    public function getName() : ?string {
        return isset($_SESSION['name']) ? $_SESSION['name'] : null;
      }

    public function getUsername() : ?string {
        return $_SESSION['user_name'];
    }

      public function setId(int $id_user) {
        $_SESSION['id_user'] = $id_user;
      }
  
      public function setName(String $name) {
        $_SESSION['name'] = $name;
      }

      public function setEmail(String $email) {
        $_SESSION['email'] = $email;
      }
  
      public function addMessage(String $type, String $text) {
        $_SESSION['message'][] = array('type' => $type, 'text' => $text);
      }
  
      public function getMessages() {
        return $this->message;
      }
}