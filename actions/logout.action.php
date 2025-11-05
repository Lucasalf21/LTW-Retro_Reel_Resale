<?php
  declare(strict_types = 1);
  require_once(dirname(__DIR__).'/database/session.class.php');
  $session = new Session();
  
  $session->logOut();
  header('Location: ../templates/main_page/index.php');