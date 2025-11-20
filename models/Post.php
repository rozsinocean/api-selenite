<?php

class Post {
    public $post_id;
    public $author_id;
    public $community_id;
    public $text;
    public $image;
    public $exclusive;
    public $created_at;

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

    public function savePostData($data) {
        if (isset($data['post_id'])) {
            $stmt = $this->db->prepare("
                UPDATE posts
                SET
                    community_id = :community_id,
                    text = :text,
                    image = :image,
                    exclusive = :exclusive
                WHERE post_id = :post_id
            ");
            $stmt->execute([
                'community_id' => $data['community_id'] ?? null,
                'text' => $data['text'] ?? null,
                'image' => $data['image'] ?? null,
                'exclusive' => $data['exclusive'] ?? 0,
                'post_id' => $data['post_id']
            ]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO posts (author_id, community_id, text, image, exclusive)
                VALUES (:author_id, :community_id, :text, :image, :exclusive)
            ");
            $stmt->execute([
                'author_id' => $data['author_id'],
                'community_id' => $data['community_id'] ?? null,
                'text' => $data['text'] ?? null,
                'image' => $data['image'] ?? null,
                'exclusive' => $data['exclusive'] ?? 0
            ]);
        }
    }

    public function removePost($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE post_id = :post_id");
        $stmt->execute(['post_id' => $id]);
    }

    public function postExists(int $post_id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE post_id = :post_id");
        $stmt->execute(['post_id' => $post_id]);
        return $stmt->fetchColumn() > 0;
    }
}