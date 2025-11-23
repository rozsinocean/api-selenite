<?php

require_once 'utils/token.php';
require_once 'models/follow.php';

class FollowController {
    private $db;
    private $follow;

    public function __construct($db) {
        $this->db = $db;
        $this->follow = new Follow($db);
    }

    public function getFollowing() {
        $userData = requireAuth();
        return $this->follow->findFollowing($userData['id']);
    }
    public function checkFollowing($params) {
        $userData = requireAuth();
        
        $filteredData = [
            'user_id' => $userData['id'],
            'follows_user_id' => filter_var($params['follows_user_id'], FILTER_VALIDATE_INT),
        ];

        if ($filteredData['user_id'] <= 0 || $filteredData['follows_user_id'] <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid IDs']);
            exit;
        }

        return ['is_following' => $this->follow->isFollowing($filteredData)];
    }

    public function getFollowerCount($params) {
        requireAuth();
        
        $followsUserId = filter_var($params['follows_user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($followsUserId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid user ID']);
            exit;
        }
        return ['followers_count' => $this->follow->countFollowers($followsUserId)];
    }

    public function putFollowData($params) {
        try {
            $this->db->beginTransaction();
            $userData = requireAuth();
            
            $filteredData = [
                'user_id' => $userData['id'],
                'follows_user_id' => filter_var($params['follows_user_id'], FILTER_VALIDATE_INT),
            ];
            
            if ($filteredData['user_id'] === $filteredData['follows_user_id']) {
                http_response_code(400);
                echo json_encode(['error' => 'You cannot follow yourself']);
                exit;
            }

            if($this->follow->isFollowing($filteredData)) {
                http_response_code(400);
                echo json_encode(['error'=> 'Already following']);
                exit;
            }
            
            $this->follow->saveFollowData($filteredData);
            $this->db->commit();
            return ['message' => 'Follower saved successfully'];
        } catch (Exception $e) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error'=> $e->getMessage()]);
            exit;
        }
    }

    public function deleteFollowById($params) {
        $userData = requireAuth();
        
        $filteredData = [
            'user_id' => $userData['id'],
            'follows_user_id' => filter_var($params['follows_user_id'] ?? null, FILTER_VALIDATE_INT)
        ];

        if ($filteredData['user_id'] === $filteredData['follows_user_id']) {
            http_response_code(400);
            echo json_encode(['error' => 'You cannot unfollow yourself']);
            exit;
        }
        
        $this->follow->removeFollowData($filteredData);
        return ['message' => 'Follower deleted successfully'];
    }
}