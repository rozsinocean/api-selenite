<?php

require_once 'models/Like.php';
require_once 'utils/token.php';

class LikeController {
    private $like;

    public function __construct($db) {
        $this->like = new Like($db);
    }

    private function requireAuth() {
        $user = getAuthUser(TOKEN_SECRET);
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid or missing token']);
            exit;
        }
        return $user;
    }

    public function addLike($params) {
        $user = $this->requireAuth();
        $postId = filter_var($params['post_id'], FILTER_VALIDATE_INT);
        if ($postId === false) {
            http_response_code(400);
            return ['error' => 'Invalid post_id'];
        }
        
        return $this->like->addLike($user['id'], $params['post_id']);
    }

    public function removeLike($params) {
        $user = $this->requireAuth();
        $postId = filter_var($params['post_id'], FILTER_VALIDATE_INT);
        if ($postId === false) {
            http_response_code(400);
            return ['error' => 'Invalid post_id'];
        }
        return $this->like->removeLike($user['id'], $postId);
    }

    public function countLikes($params) {
        $this->requireAuth();
        $postId = filter_var($params['post_id'], FILTER_VALIDATE_INT);
        if ($postId === false) {
            http_response_code(400);
            return ['error' => 'Invalid post_id'];
        }
        return ['likes' => $this->like->countLikes($postId)];
    }

    public function isLiked($params) {
        $user = $this->requireAuth();
        $postId = filter_var($params['post_id'], FILTER_VALIDATE_INT);
        if ($postId === false) {
            http_response_code(400);
            return ['error' => 'Invalid post_id'];
        }
        return ['is_liked' => $this->like->isLiked($user['id'], $postId)];
    }

    public function getLikesByUser($params) {
        $this->requireAuth();
        $userId = filter_var($params['user_id'], FILTER_VALIDATE_INT);
        if ($userId === false) {
            http_response_code(400);
            return ['error' => 'Invalid user_id'];
        }
        return $this->like->getLikesByUser($userId);
    }
}