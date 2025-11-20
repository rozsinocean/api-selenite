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
                    avatar = :avatar
                WHERE community_id = :community_id AND user_id = :user_id
            ");
            $stmt->execute([
                'community_id' => $data['community_id'],
                'user_id'      => $data['user_id'],
                'name'         => $data['name'],
                'category'     => $data['category'],
                'background'   => $data['background'],
                'avatar'       => $data['avatar']
            ]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO communities (user_id, name, category, background, avatar)
                VALUES (:user_id, :name, :category, :background, :avatar)
            ");
            $stmt->execute([
                'user_id'    => $data['user_id'],
                'name'       => $data['name'],
                'category'   => $data['category'],
                'background' => $data['background'],
                'avatar'     => $data['avatar']
            ]);
        }
    }

    public function removeCommunity($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM communities WHERE community_id = :id AND user_id = :user_id");
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}