<?php

require_once 'models/Comment.php';
require_once 'utils/token.php';

class CommentController {
    private $comment;

    public function __construct($db) {
        $this->comment = new Comment($db);
    }

    public function createComment($params) {
        $userData = getAuthUser(TOKEN_SECRET);
        if (!$userData) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid or missing token']);
            exit;
        }

        $filteredData = [
            'user_id'   => $userData['id'],
            'post_id'   => filter_var($params['post_id'] ?? null, FILTER_VALIDATE_INT),
            'text'      => !empty($params['text']) ? filter_var($params['text'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
        ];

        if ($filteredData['post_id'] <= 0 || empty($filteredData['text'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Comment must contain text and valid post ID']);
            exit;
        }

        $newId = $this->comment->createComment($filteredData);

        return ['message' => 'Comment added', 'comment_id' => $newId];
    }

    public function getCommentsByPost($params) {
        $userData = getAuthUser(TOKEN_SECRET);
        if (!$userData) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid or missing token']);
            exit;
        }
        
        $filteredData = [
            'post_id' => filter_var($params['post_id'] ?? null, FILTER_VALIDATE_INT),
        ];

        if ($filteredData['post_id'] <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid post ID']);
            exit;
        }

        $comments = $this->comment->findCommentsByPost($filteredData['post_id']);

        foreach ($comments as &$c) {
            if (!empty($c['avatar'])) {
                $c['avatar'] = base64_encode($c['avatar']);
            }
            if (!empty($c['text'])) {
                $c['text'] = filter_var($c['text'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            }
            if (!empty($c['username'])) {
                $c['username'] = filter_var($c['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            }
        }

        return $comments;
    }

    public function deleteComment($params) {
        $userData = getAuthUser(TOKEN_SECRET);
        if (!$userData) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid or missing token']);
            exit;
        }

        $filteredData = [
            'comment_id' => filter_var($params['comment_id'] ?? null, FILTER_VALIDATE_INT),
        ];

        if ($filteredData['comment_id'] <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid comment ID']);
            exit;
        }

        $success = $this->comment->deleteComment($filteredData['comment_id'], $userData['id']);

        return ['deleted' => $success ? true : false];
    }
}