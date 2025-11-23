<?php

class Follow {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findFollowing($userId) {
        $stmt = $this->db->prepare("
            SELECT u.* 
            FROM follows f
            JOIN users u ON u.user_id = f.follows_user_id
            WHERE f.user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function isFollowing($data) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM follows 
            WHERE user_id = :user_id AND follows_user_id = :follows_user_id
        ");
        $stmt->execute([
            'user_id' => $data['user_id'],
            'follows_user_id'=> $data['follows_user_id']
        ]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] > 0;
    }

    public function countFollowers($followsUserId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total 
            FROM follows 
            WHERE follows_user_id = :follows_user_id
        ");
        $stmt->execute(['follows_user_id' => $followsUserId]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$row['total'];
    }

    public function saveFollowData($data) {
        $stmt = $this->db->prepare("
            INSERT INTO follows (user_id, follows_user_id)
            VALUES (:user_id, :follows_user_id)
        ");
        $stmt->execute([
            'user_id' => $data['user_id'],
            'follows_user_id'=> $data['follows_user_id']
        ]);
    }

    public function removeFollowData($data) {
        $stmt = $this->db->prepare("DELETE FROM follows WHERE user_id = :user_id AND follows_user_id = :follows_user_id");
        $stmt->execute([
            'user_id' => $data['user_id'],
            'follows_user_id'=> $data['follows_user_id']
        ]);
    }
}