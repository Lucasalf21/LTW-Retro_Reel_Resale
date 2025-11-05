<?php

class Item{
    public int $id_item;
    public String $name_;
    public int $price;
    public String $condition;
    public int $year_item;
    public int $n_hand_product;
    public bool $sold;
    public String $photo;
    public int $id_seller;
    public int $id_category;

    public function __construct(int $id_item, String $name_, float $price, String $condition, int $year_item, bool $sold, String $photo, int $id_seller, string $category){

        $this->id_item = $id_item;
        $this->name = $name_;
        $this->price = $price;
        $this->condition = $condition;
        $this->year_item = $year_item;
        $this->sold = $sold;
        $this->photo = $photo;
        $this->id_seller = $id_seller;
        $this->id_category = $category;
    }

    public static function createItem(PDO $db, string $name_, float $price, string $condition, int $year_item, string $photo, int $id_seller, string $category): bool{
        $sold = 0;
        $stmt = $db->prepare('
        INSERT INTO Item (name_, price, condition, year_item, sold, photo, id_seller, category) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ');
        return $stmt->execute([$name_, $price, $condition, $year_item, $sold, $photo, $id_seller, $category]);
    }

    public static function getItems(PDO $db): array{
        $stmt = $db->prepare('SELECT * FROM Item');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getUnsoldItems(PDO $db){
        $stmt = $db->prepare('SELECT * FROM Item WHERE sold = 0');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getSeller(PDO $db, int $id_seller): array{
        $stmt = $db->prepare('SELECT * FROM User WHERE id_user = ?');
        $stmt->execute([$id_seller]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function getItem(PDO $db, $id_item){
        if (!is_numeric($id_item)) {
            $id_item = (int) $id_item;
        }
        $stmt = $db->prepare('SELECT * FROM Item WHERE id_item = ?');
        $stmt->execute([$id_item]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    static public function isInWishlist(PDO $db, int $id_user, int $id_item): bool{
        $stmt = $db->prepare('SELECT * FROM WishList WHERE user_id = ? AND item_id = ?');
        $stmt->execute([$id_user, $id_item]);
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    static public function isInShoppingCart(PDO $db, int $id_user, int $id_item): bool{
        $stmt = $db->prepare('SELECT * FROM ShoppingCart WHERE user_id = ? AND item_id = ?');
        $stmt->execute([$id_user, $id_item]);
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }
}