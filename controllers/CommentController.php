<?php

require_once 'models/Comment.php';
require_once 'models/Post.php';
require_once 'utils/token.php';

class CommentController {
    private $comment;
    private $post;

    public function __construct($db) {
        $this->comment = new Comment($db);
        $this->post = new Post($db);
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

    public function createComment($params) {
        $user = $this->requireAuth();

        $filteredData = [
            'user_id'   => $user['id'],
            'post_id'   => filter_var($params['post_id'] ?? null, FILTER_VALIDATE_INT),
            'text'      => !empty($params['text']) ? filter_var($params['text'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
        ];

        if ($filteredData['post_id'] <= 0 || empty($filteredData['text'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Comment must contain text and valid post ID']);
            exit;
        }

        if (!$this->post->findPostById($filteredData['post_id'])) {
            http_response_code(404);
            echo json_encode(['error' => 'Post not found']);
            exit;
        }

        $newId = $this->comment->createComment($filteredData);

        return ['message' => 'Comment added', 'comment_id' => $newId];
    }

    public function getCommentsByPost($params) {
        $this->requireAuth();
        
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
        $user = $this->requireAuth();

        $filteredData = [
            'user_id'   => $user['id'],
            'comment_id' => filter_var($params['comment_id'] ?? null, FILTER_VALIDATE_INT),
        ];

        if ($filteredData['comment_id'] <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid comment ID']);
            exit;
        }

        $success = $this->comment->deleteComment($filteredData);

        return ['deleted' => $success ? true : false];
    }
}