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
            $fields = [];
            $params = [
                'community_id' => $data['community_id'],
                'user_id' => $data['user_id']
            ];

            if (!empty($data['name'])) {
                $fields[] = "name = :name";
                $params['name'] = $data['name'];
            }

            if (!empty($data['category'])) {
                $fields[] = "category = :category";
                $params['category'] = $data['category'];
            }

            if (!empty($data['background']) && !empty($data['background_mime'])) {
                $fields[] = "background = :background";
                $fields[] = "background_mime = :background_mime";
                $params['background'] = $data['background'];
                $params['background_mime'] = $data['background_mime'];
            }

            if (!empty($data['avatar']) && !empty($data['avatar_mime'])) {
                $fields[] = "avatar = :avatar";
                $fields[] = "avatar_mime = :avatar_mime";
                $params['avatar'] = $data['avatar'];
                $params['avatar_mime'] = $data['avatar_mime'];
            }

            if (!empty($fields)) {
                $sql = "UPDATE communities SET " . implode(", ", $fields) . " 
                        WHERE community_id = :community_id AND user_id = :user_id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);
            }

        } else {
            $stmt = $this->db->prepare("
                INSERT INTO communities (user_id, name, category, background, background_mime, avatar, avatar_mime)
                VALUES (:user_id, :name, :category, :background, :background_mime, :avatar, :avatar_mime)
            ");
            $stmt->execute([
                'user_id' => $data['user_id'],
                'name' => $data['name'],
                'category' => $data['category'],
                'background' => $data['background'] ?? null,
                'background_mime' => $data['background_mime'] ?? null,
                'avatar' => $data['avatar'] ?? null,
                'avatar_mime' => $data['avatar_mime'] ?? null
            ]);
            return $this->db->lastInsertId();
        }
    }

    public function removeCommunity($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM communities WHERE community_id = :id AND user_id = :user_id");
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}