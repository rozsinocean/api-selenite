<?php

class Comment {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function createComment($data) {
        $stmt = $this->db->prepare("
            INSERT INTO comments (post_id, user_id, text)
            VALUES (:post_id, :user_id, :text)
        ");
        $stmt->execute([
            'post_id' => $data['post_id'],
            'user_id' => $data['user_id'],
            'text' => $data['text']
        ]);

        return $this->db->lastInsertId();
    }

    public function findCommentsByPost($postId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.name AS username, u.avatar
            FROM comments c
            JOIN users u ON u.user_id = c.user_id
            WHERE c.post_id = :post_id
            ORDER BY c.created_at ASC
        ");
        $stmt->execute(['post_id' => $postId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function countComments($postId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total FROM comments
            WHERE post_id = :post_id
        ");
        $stmt->execute(['post_id' => $postId]);

        return (int)$stmt->fetchColumn();
    }

    public function deleteComment($data) {
        $stmt = $this->db->prepare("
            DELETE FROM comments 
            WHERE comment_id = :comment_id AND user_id = :user_id
        ");
        return $stmt->execute([
            'comment_id' => $data['comment_id'],
            'user_id' => $data['user_id'],
        ]);
    }
}