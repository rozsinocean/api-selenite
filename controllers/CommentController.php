<?php

require_once 'models/Comment.php';
require_once 'models/Post.php';
require_once 'models/User.php';
require_once 'utils/token.php';

class CommentController {
    private $db;
    private $comment;
    private $post;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->comment = new Comment($db);
        $this->post = new Post($db);
        $this->user = new User($db);
    }

    public function createComment($params) {
        $user = requireAuth();

        $filteredData = [
            'user_id' => $user['id'],
            'post_id' => filter_var($params['post_id'] ?? null, FILTER_VALIDATE_INT),
            'text' => !empty($params['text']) ? filter_var($params['text'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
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
        try {
            $this->db->beginTransaction();

            requireAuth();

            $postId = filter_var($params['post_id'] ?? null, FILTER_VALIDATE_INT);
            if ($postId <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid post ID']);
                exit;
            }

            $comments = $this->comment->findCommentsByPost($postId);

            foreach ($comments as &$c) {
                $user = $this->user->findUserById($c['user_id']);
                if ($user) {
                    $c['name'] = $user['name'];
                    $c['avatar'] = !empty($user['avatar']) ? base64_encode($user['avatar']) : null;
                    $c['avatar_mime'] = !empty($user['avatar_mime']) ? trim($user['avatar_mime']) : null;
                }
            }

            $this->db->commit();
            return $comments;

        } catch (Exception $err) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $err->getMessage()]);
        }
    }

    public function deleteComment($params) {
        $user = requireAuth();

        $filteredData = [
            'user_id' => $user['id'],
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