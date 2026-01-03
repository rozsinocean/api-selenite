<?php

class Post {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findAllPosts($userId) {
        $stmt = $this->db->prepare(
            "SELECT p.* FROM posts p
            WHERE p.exclusive = 0 
            OR p.author_id = :user_id
            OR EXISTS (
                SELECT 1 FROM follows f 
                WHERE f.follows_user_id = p.author_id AND f.user_id = :user_id
            )
            OR EXISTS (
                SELECT 1 FROM community_members cm 
                WHERE cm.community_id = p.community_id 
                AND cm.user_id = :user_id 
                AND cm.active = 1 -- APENAS SE ESTIVER ATIVO
            )
            ORDER BY p.created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPostById($postId, $userId) {
        $stmt = $this->db->prepare(
            "SELECT p.* FROM posts p
            WHERE p.post_id = :post_id 
            AND (
                p.exclusive = 0 
                OR p.author_id = :user_id
                OR EXISTS (
                    SELECT 1 FROM follows f 
                    WHERE f.follows_user_id = p.author_id AND f.user_id = :user_id
                )
                OR EXISTS (
                    SELECT 1 FROM community_members cm 
                    WHERE cm.community_id = p.community_id 
                    AND cm.user_id = :user_id 
                    AND cm.active = 1
                )
            )
        ");
        $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findPostsByAuthor($authorId, $userId) {
        $stmt = $this->db->prepare(
            "SELECT p.* FROM posts p
            WHERE p.author_id = :author_id 
            AND p.community_id IS NULL 
            AND (
                p.exclusive = 0 
                OR p.author_id = :user_id
                OR EXISTS (
                    SELECT 1 FROM follows f 
                    WHERE f.follows_user_id = :author_id 
                    AND f.user_id = :user_id
                )
            )
            ORDER BY p.created_at DESC
        ");

        $stmt->execute([
            'author_id' => $authorId,
            'user_id'   => $userId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPostsByCommunity($communityId, $userId) {
        $stmt = $this->db->prepare(
            "SELECT p.* FROM posts p
            WHERE p.community_id = :community_id
            AND (
                p.exclusive = 0 
                OR p.author_id = :user_id
                OR EXISTS (
                    SELECT 1 FROM community_members cm
                    WHERE cm.community_id = p.community_id 
                    AND cm.user_id = :user_id 
                    AND cm.active = 1
                )
            )
            ORDER BY created_at DESC"
        );
        $stmt->execute([
            'community_id' => $communityId,
            'user_id' => $userId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function savePostData($data) {
        if (!empty($data['post_id'])) {
            $stmt = $this->db->prepare("
                UPDATE posts
                SET community_id = :community_id,
                    text = :text,
                    image = :image,
                    mime = :mime,
                    exclusive = :exclusive
                WHERE post_id = :post_id AND author_id = :author_id
            ");
            $success = $stmt->execute([
                'community_id' => $data['community_id'] ?? null,
                'text' => $data['text'] ?? null,
                'image' => $data['image'] ?? null,
                'mime' => $data['mime'] ?? null,
                'exclusive' => $data['exclusive'] ?? 0,
                'post_id' => $data['post_id'],
                'author_id' => $data['author_id']
            ]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO posts (author_id, community_id, text, image, mime, exclusive)
                VALUES (:author_id, :community_id, :text, :image, :mime, :exclusive)
            ");
            $success = $stmt->execute([
                'author_id' => $data['author_id'],
                'community_id' => $data['community_id'] ?? null,
                'text' => $data['text'] ?? null,
                'image' => $data['image'] ?? null,
                'mime' => $data['mime'] ?? null,
                'exclusive' => $data['exclusive'] ?? 0
            ]);
        }

        return $success;
    }

    public function removePost($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE post_id = :post_id");
        $stmt->execute(['post_id' => $id]);
    }
}