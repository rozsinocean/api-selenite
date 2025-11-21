<?php

class Community {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findAllCommunities() {
        $stmt = $this->db->prepare("SELECT * FROM communities");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findCommunityById($id) {
        $stmt = $this->db->prepare("SELECT * FROM communities WHERE community_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findCommunitiesByUser($userId) {
        $stmt = $this->db->prepare("SELECT * FROM communities WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveCommunityData($data) {
        if (!empty($data['community_id'])) {
            $stmt = $this->db->prepare("
                UPDATE communities
                SET name = :name,
                    category = :category,
                    background = :background,
                    background_mime = :background_mime,
                    avatar = :avatar,
                    avatar_mime = :avatar_mime
                WHERE community_id = :community_id AND user_id = :user_id
            ");
            $stmt->execute([
                'community_id' => $data['community_id'],
                'user_id' => $data['user_id'],
                'name' => $data['name'],
                'category' => $data['category'],
                'background' => $data['background'],
                'background_mime' => $data['background_mime'],
                'avatar' => $data['avatar'],
                'avatar_mime' => $data['avatar_mime']
            ]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO communities (user_id, name, category, background, background_mime, avatar, avatar_mime)
                VALUES (:user_id, :name, :category, :background, :background_mime, :avatar, :avatar_mime)
            ");
            $stmt->execute([
                'user_id' => $data['user_id'],
                'name' => $data['name'],
                'category' => $data['category'],
                'background' => $data['background'],
                'background_mime' => $data['background_mime'],
                'avatar' => $data['avatar'],
                'avatar_mime' => $data['avatar_mime']
            ]);
        }
    }

    public function removeCommunity($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM communities WHERE community_id = :id AND user_id = :user_id");
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}