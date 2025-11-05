<?php

declare(strict_types = 1);

class User{

    public int $id_user;
    public String $name;
    public String $user_name;
    public String $email;
    public String $password;
    public String $profile_image;
    public bool $isAdmin;

    public function __construct(int $id_user, String $name, String $user_name, String $email, String $password, String $profile_image, bool $isAdmin){

        $this->id_user=$id_user;
        $this->name=$name;
        $this->user_name=$user_name;
        $this->email=$email;
        $this->password=$password;
        $this->profile_image=$profile_image;
        $this->isAdmin=$isAdmin;
    }

    function save($db) {
        $stmt = $db->prepare('
          UPDATE User SET name = ?
          WHERE id_user = ?;
        ');
        $stmt->execute(array($this->name, $this->id_user));
    }

    static function getUserWithPassword(PDO $db, String $email, String $password) {
        $stmt = $db->prepare('
          SELECT *
          FROM User 
          WHERE lower(email) = ?;
        ');
  
        $stmt->execute([strtolower($email)]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
          return $user;
        } else{ 
          return null;
        } 
    }

    static function getUserWithUsername($db, String $username){
        $stmt = $db->prepare('
          SELECT *
          FROM User 
          WHERE user_name = ?;
        ');

        $stmt->execute(array($username));
        return $stmt->fetch();
    }

    static function getUserWithEmail($db, String $email){
        $stmt = $db->prepare('
          SELECT *
          FROM User 
          WHERE email = ?;
        ');

        $stmt->execute(array($email));
        return $stmt->fetch();
    }

    static function getUserWithId($db, int $id){
        $stmt = $db->prepare('
          SELECT *
          FROM User 
          WHERE id_user = ?;
        ');

        $stmt->execute(array($id));
        return $stmt->fetch();
    }

    public function getUser(PDO $db, int $id_user){
        $stmt = $db->prepare('
        SELECT id_user, name, user_name, email, password, profile_image
        FROM User 
        WHERE id_user = ?;
      ');
      $stmt->execute(array($id_user));
      $user = $stmt->fetch();

      return new User(
        $user['id_user'],
        $user['name'],
        $user['user_name'],
        $user['email'],
        $user['password'],
        $user['profile_image']
      );
    }
    function getUsername(PDO $db, int $user_name){
        $stmt = $db->prepare('
        SELECT user_name
        FROM User 
        WHERE user_name = ?;
        ');
        $stmt->execute(array($user_name));
        $user = $stmt->fetch();
        return new User(
        $user['user_name'],
        );
    }

    public static function createUser(PDO $db, String $name, String $user_name, String $email, String $password, String $profile_image,  bool $isAdmin): bool{
        if ($profile_image == ''){
            $profile_image = 'default.jpg';
        }

        $stmt = $db->prepare('
            INSERT INTO User (name, user_name, email, password, profile_image, isAdmin)
            VALUES (?, ?, ?, ?, ?, ?);
        ');


        return $stmt->execute([$name, $user_name , $email, $password, $profile_image, $isAdmin]);
    }

    public function addToWishList(PDO $db, int $id_item){
        $stmt = $db->prepare('
            INSERT INTO WishList(id_user, id_item)
            VALUES (?, ?);
        ');

        return $stmt->execute([$this->id_user, $id_item]);
    }

    public function removeFromWishList(PDO $db, int $id_item){
        $stmt = $db->prepare('
            DELETE FROM WishList
            WHERE id_user = ? AND id_item = ?;
        ');

        return $stmt->execute([$this->id_user, $id_item]);
    }

    public function getWishList(PDO $db){
        $stmt = $db->prepare('
            SELECT id_item
            FROM WishList
            WHERE id_user = ?;
        ');

        $stmt->execute([$this->id_user]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getWishListItems(PDO $db){
        $stmt = $db->prepare('
            SELECT *
            FROM Item
            WHERE id_item IN (
                SELECT item_id
                FROM WishList
                WHERE user_id = ?
            );
        ');

        $stmt->execute([$this->id_user]);
        return $stmt->fetchAll();
    }
}

