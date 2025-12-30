<?php

class Post {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findAllPosts() {
        $stmt = $this->db->prepare("SELECT * FROM posts ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPostById($id) {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE post_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findPostsByAuthor($author_id) {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE author_id = :author_id ORDER BY created_at DESC");
        $stmt->execute(['author_id' => $author_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPostsByCommunity($communityId) {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE community_id = :community_id ORDER BY created_at DESC");
        $stmt->execute(['community_id' => $communityId]);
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