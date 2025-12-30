<?php

class User {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function findAllUsers() {
        $stmt = $this->db->prepare("SELECT * FROM users");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE user_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findUsersByCommunityId($id) {
        $stmt = $this->db->prepare("SELECT u.user_id, u.name, u.avatar, u.avatar_mime FROM community_members m JOIN users u ON m.user_id = u.user_id WHERE m.community_id = :id and active = 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveUserData($data) {
        if (!empty($data['user_id'])) {

            $fields = [];
            $params = ['user_id' => $data['user_id']];

            if (!empty($data['name'])) {
                $fields[] = "name = :name";
                $params['name'] = $data['name'];
            }

            if (!empty($data['email'])) {
                $fields[] = "email = :email";
                $params['email'] = $data['email'];
            }

            if (!empty($data['password'])) {
                $fields[] = "password = :password";
                $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }

            if (!empty($data['birth'])) {
                $fields[] = "birth = :birth";
                $params['birth'] = $data['birth'];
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
                $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE user_id = :user_id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);
            }

        } else {
            $stmt = $this->db->prepare("
                INSERT INTO users (name, email, birth, password, background, background_mime, avatar, avatar_mime)
                VALUES (:name, :email, :birth, :password, :background, :background_mime, :avatar, :avatar_mime)
            ");
            $stmt->execute([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'birth' => $data['birth'] ?? null,
                'background' => $data['background'] ?? null,
                'background_mime' => $data['background_mime'] ?? null,
                'avatar' => $data['avatar'] ?? null,
                'avatar_mime' => $data['avatar_mime'] ?? null
            ]);
        }
    }

    public function removeUserData($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $id]);
    }
}