<?php

declare(strict_types = 1);

class WishList{
    public int $id_user;
    public int $id_item;

    public function __construct(int $id_user, int $id_item){
        $this->id_user = $id_user;
        $this->id_item = $id_item;
    }
}