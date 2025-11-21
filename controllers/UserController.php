<?php

require_once 'utils/token.php';
require_once 'models/User.php';

class UserController {
    private $db;
    private $user;
    
    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    public function putUserData($data) {
        $allowedMimes = ['image/png', 'image/jpeg', 'image/gif'];
        $backgroundMime = !empty($data['background_mime']) ? trim($data['background_mime']) : null;
        $avatarMime = !empty($data['avatar_mime']) ? trim($data['avatar_mime']) : null;

        if ($backgroundMime && !in_array($backgroundMime, $allowedMimes, true)) {
            http_response_code(400);
            echo json_encode(['error' => 'Unsupported background image type']);
            exit;
        }

        if ($avatarMime && !in_array($avatarMime, $allowedMimes, true)) {
            http_response_code(400);
            echo json_encode(['error' => 'Unsupported avatar image type']);
            exit;
        }

        $filteredData = [
            'user_id' => filter_var($data['user_id'] ?? null, FILTER_VALIDATE_INT),
            'name' => !empty($data['name']) ? filter_var($data['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'email' => !empty($data['email']) ? filter_var($data['email'], FILTER_SANITIZE_EMAIL) : null,
            'password' => !empty($data['password']) ? $data['password'] : null,
            'birth' => !empty($data['birth']) ? filter_var($data['birth'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'background' => !empty($data['background']) ? base64_decode($data['background']) : null,
            'background_mime' => $backgroundMime,
            'avatar' => !empty($data['avatar']) ? base64_decode($data['avatar']) : null,
            'avatar_mime' => $avatarMime,
        ];

        if (empty($filteredData['name']) || empty($filteredData['email']) || empty($filteredData['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Name, email, and password are required']);
            exit;
        }

        $this->user->saveUserData($filteredData);
        return ['message' => 'User saved successfully'];
    }

    public function getAllUsers() {
        try {
            $this->db->beginTransaction();

            requireAuth();
            $users = $this->user->findAllUsers();

            foreach ($users as &$user) {
                if (!empty($user['avatar'])) {
                    $user['avatar'] = base64_encode($user['avatar']);
                }
                if (!empty($user['background'])) {
                    $user['background'] = base64_encode($user['background']);
                }
            }

            $this->db->commit();
            return $users;

        } catch (Exception $err) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $err->getMessage()]);
        }
    }

    public function getUserById($params) {
        try {
            $this->db->beginTransaction();

            requireAuth();
            $userId = filter_var($params['user_id'] ?? null, FILTER_VALIDATE_INT);

            if ($userId <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid user ID']);
                exit;
            }

            $user = $this->user->findUserbyId($userId);

            if (!$user) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                exit;
            }

            if (!empty($user['avatar'])) {
                $user['avatar'] = base64_encode($user['avatar']);
            }
            if (!empty($user['background'])) {
                $user['background'] = base64_encode($user['background']);
            }

            $this->db->commit();
            return $user;

        } catch (Exception $err) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $err->getMessage()]);
        }
    }

    public function deleteUserById($params) {
        $userData = requireAuth();
        $userId = filter_var($params['user_id'] ?? null, FILTER_VALIDATE_INT);

        if ($userId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid user ID']);
            exit;
        }

        $user = $this->user->findUserbyId($userId);

        if (!$user) {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
            exit;
        }

        if ($user['user_id'] !== $userData['id']) {
            http_response_code(403);
            echo json_encode(['error' => 'You are not allowed to delete this user']);
            exit;
        }

        $this->user->removeUserData($userId);
        return ['message' => 'User deleted successfully'];
    }
}