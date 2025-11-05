<?php

class Chat {

    public int $chat_id;
    public int $user1_id;
    public int $user2_id;
    public String $sent_at;

    public function __construct(int $chat_id, int $user1_id, int $user2_id, String $sent_at) {
        $this->chat_id = $chat_id;
        $this->user1_id = $user1_id;
        $this->user2_id = $user2_id;
        $this->sent_at = $sent_at;
    }

    public function getChatId() : int {
        return $this->chat_id;
    }
    public function getUser1Id() : int {
        return $this->user1_id;
    }
    public function getUser2Id() : int {
        return $this->user2_id;
    }
    public function getSentAt() : String {
        return $this->sent_at;
    }

    public static function sendMessage($db, int $chat_id, int $sender_id, String $content) {
        $stmt = $db->prepare('INSERT INTO Messages (chat_id, sender_id, content) VALUES (?,?,?)');
        $stmt->execute(array($chat_id, $sender_id, $content));
    }

    public static function getMessage($db, int $chat_id) {
        $stmt = $db->prepare('SELECT * FROM Messages WHERE chat_id = ? ORDER BY sent_at ASC');
        $stmt->execute(array($chat_id));
        return $stmt->fetchAll();
    }

}