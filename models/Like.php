<?php

class Like {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function addLike($userId, $postId) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO post_likes (user_id, post_id)
                VALUES (:user_id, :post_id)
            ");
            $stmt->execute([
                'user_id' => $userId,
                'post_id' => $postId
            ]);
            return ['success' => true, 'message' => 'Like added'];
        } catch (PDOException $e) {
            http_response_code(500);
            return ['error' => 'Database error', 'details' => $e->getMessage()];
        }
    }

    public function removeLike($userId, $postId) {
        $stmt = $this->db->prepare("
            DELETE FROM post_likes
            WHERE user_id = :user_id AND post_id = :post_id
        ");
        $stmt->execute([
            'user_id' => $userId,
            'post_id' => $postId
        ]);

        return ['message' => 'Like removed'];
    }

    public function isLiked($userId, $postId) {
        $stmt = $this->db->prepare("
            SELECT 1 FROM post_likes
            WHERE user_id = :user_id AND post_id = :post_id
        ");
        $stmt->execute([
            'user_id' => $userId,
            'post_id' => $postId
        ]);

        return (bool)$stmt->fetch();
    }

    public function countLikes($postId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total FROM post_likes
            WHERE post_id = :post_id
        ");
        $stmt->execute(['post_id' => $postId]);

        return (int)$stmt->fetchColumn();
    }

    public function getLikesByPost($postId) {
        $stmt = $this->db->prepare("
            SELECT user_id FROM post_likes
            WHERE post_id = :post_id
        ");
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLikesByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT post_id FROM post_likes
            WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}