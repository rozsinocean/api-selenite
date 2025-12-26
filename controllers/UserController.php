<?php

require_once 'utils/token.php';
require_once 'utils/image_verification.php';
require_once 'models/User.php';

class UserController {
    private $db;
    private $user;
    
    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    public function putUserData($data) {
        list($decodedBackground, $backgroundMime) = imageVerification($data['background'], $data['background_mime'], 'background');
        list($decodedAvatar, $avatarMime) = imageVerification($data['avatar'], $data['avatar_mime'], 'avatar');

        $filteredData = [
            'name' => !empty($data['name']) ? filter_var($data['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'email' => !empty($data['email']) ? filter_var($data['email'], FILTER_SANITIZE_EMAIL) : null,
            'password' => !empty($data['password']) ? $data['password'] : null,
            'birth' => !empty($data['birth']) ? filter_var($data['birth'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'background' => !empty($data['background']) ? $decodedBackground : null,
            'background_mime' => $backgroundMime,
            'avatar' => !empty($data['avatar']) ? $decodedAvatar : null,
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

    public function changeUserData($data) {
        $userData = requireAuth();

        list($decodedBackground, $backgroundMime) = imageVerification($data['background'] ?? null, $data['background_mime'] ?? null, 'background');
        list($decodedAvatar, $avatarMime) = imageVerification($data['avatar'] ?? null, $data['avatar_mime'] ?? null, 'avatar');
        
        $filteredData = [
            'user_id' => filter_var($userData['id'] ?? null, FILTER_VALIDATE_INT),
            'name' => !empty($data['name']) ? filter_var($data['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'email' => !empty($data['email']) ? filter_var($data['email'], FILTER_SANITIZE_EMAIL) : null,
            'password' => !empty($data['password']) ? $data['password'] : null,
            'birth' => !empty($data['birth']) ? filter_var($data['birth'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'background' => !empty($data['background']) ? $decodedBackground : null,
            'background_mime' => $backgroundMime,
            'avatar' => !empty($data['avatar']) ? $decodedAvatar : null,
            'avatar_mime' => $avatarMime,
        ];

        if (empty($userData['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'User require.']);
            exit;
        }

        $this->user->saveUserData($filteredData);
        return ['message' => 'User changed successfully'];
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

            $user = $this->user->findUserById($userId);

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

        $user = $this->user->findUserById($userId);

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