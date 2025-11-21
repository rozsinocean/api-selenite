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

    public function findUserbyId($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE user_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findUserbyEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function saveUserData($data) {
        if (isset($data['user_id'])) {
            $stmt = $this->db->prepare("
                UPDATE users
                SET
                    name = :name,
                    email = :email,
                    birth = :birth,
                    password = :password,
                    background = :background,
                    background_mime = :background_mime,
                    avatar = :avatar,
                    avatar_mime = :avatar_mime
                WHERE user_id = :user_id
            ");
            $stmt->execute([
                'user_id' => $data['user_id'],
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'birth' => $data['birth'] ?? null,
                'background' => $data['background'] ?? null,
                'background_mime' => $data['background_mime'] ?? null,
                'avatar' => $data['avatar'] ?? null,
                'avatar_mime' => $data['avatar_mime'] ?? null
            ]);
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