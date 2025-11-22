<?php

require_once 'utils/token.php';
require_once 'models/Post.php';
require_once 'models/Like.php';
require_once 'models/Comment.php';
require_once 'models/Community.php';
require_once 'models/User.php';

class PostController {
    private $db;
    private $post;
    private $like;
    private $comment;
    private $community;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->post = new Post($db);
        $this->like = new Like($db);
        $this->comment = new Comment($db);
        $this->community = new Community($db);
        $this->user = new User($db);
    }

    public function putPostData($data) {
        $userData = requireAuth();

        $allowedMimes = ['image/png', 'image/jpeg', 'image/gif'];
        $mime = !empty($data['mime']) ? trim($data['mime']) : null;

        if ($mime && !in_array($mime, $allowedMimes, true)) {
            http_response_code(400);
            echo json_encode(['error' => 'Unsupported image type']);
            exit;
        }

        $filteredData = [
            'post_id' => filter_var($data['post_id'] ?? null, FILTER_VALIDATE_INT),
            'author_id' => $userData['id'],
            'community_id' => !empty($data['community_id']) ? filter_var($data['community_id'], FILTER_VALIDATE_INT) : null,
            'text' => !empty($data['text']) ? filter_var($data['text'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
            'image' => !empty($data['image']) ? base64_decode($data['image'], true) : null,
            'mime' => $mime,
            'exclusive' => isset($data['exclusive']) ? (int)$data['exclusive'] : 0,
        ];

        if (empty($filteredData['text']) && empty($filteredData['image'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Post must have text or image']);
            return;
        }

        $this->post->savePostData($filteredData);
        return ['message' => 'Post saved successfully'];
    }

    public function getAllPosts() {
        try {
            $this->db->beginTransaction();

            $userData = requireAuth();
            $posts = $this->post->findAllPosts();

            foreach ($posts as &$post) {
                if (!empty($post['image'])) {
                    $post['image'] = base64_encode($post['image']);
                }

                $post['likes'] = $this->like->countLikes($post['post_id']);
                $post['is_liked'] = $this->like->isLiked($userData['id'], $post['post_id']);

                $post['comments'] = $this->comment->countComments($post['post_id']);

                if (!empty($post['community_id'])) {
                    $community = $this->community->findCommunityById($post['community_id']);
                    if ($community) {
                        $post['name'] = $community['name'];
                        $post['avatar_mime'] = $community['avatar_mime'] ?? null;
                    }
                } else {
                    $author = $this->user->findUserById($post['author_id']);
                    if ($author) {
                        $post['name'] = $author['name'];
                        $post['avatar_mime'] = $author['avatar_mime'] ?? null;
                    }
                }
            }

            $this->db->commit();
            return $posts;

        } catch (Exception $err) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $err->getMessage()]);
        }
    }

    public function getPostById($params) {
        try {
            $this->db->beginTransaction();

            $userData = requireAuth();
            $postId = filter_var($params['post_id'] ?? null, FILTER_VALIDATE_INT);

            if ($postId <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid post ID']);
                exit;
            }

            $post = $this->post->findPostById($postId);

            if (!$post) {
                http_response_code(404);
                echo json_encode(['error' => 'Post not found']);
                exit;
            }

            if (!empty($post['image'])) {
                $post['image'] = base64_encode($post['image']);
            }

            $post['likes'] = $this->like->countLikes($postId);
            $post['is_liked'] = $this->like->isLiked($userData['id'], $postId);

            $post['comments'] = $this->comment->countComments($post['post_id']);
            
            if (!empty($post['community_id'])) {
                $community = $this->community->findCommunityById($post['community_id']);
                if ($community) {
                    $post['name'] = $community['name'];
                    $post['avatar_mime'] = $community['avatar_mime'] ?? null;
                }
            } else {
                $author = $this->user->findUserById($post['author_id']);
                if ($author) {
                    $post['name'] = $author['name'];
                    $post['avatar_mime'] = $author['avatar_mime'] ?? null;
                }
            }

            $this->db->commit();
            return $post;

        } catch (Exception $err) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $err->getMessage()]);
        }
    }

    public function getPostsByAuthor($params) {
        try {
            $this->db->beginTransaction();

            $userData = requireAuth();
            $authorId = filter_var($params['author_id'] ?? null, FILTER_VALIDATE_INT);

            if ($authorId <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid author ID']);
                exit;
            }

            $posts = $this->post->findPostsByAuthor($authorId);

            foreach ($posts as &$post) {
                if (!empty($post['image'])) {
                    $post['image'] = base64_encode($post['image']);
                }

                $post['likes'] = $this->like->countLikes($post['post_id']);
                $post['is_liked'] = $this->like->isLiked($userData['id'], $post['post_id']);

                $post['comments'] = $this->comment->countComments($post['post_id']);

                $author = $this->user->findUserById($post['author_id']);
                if ($author) {
                    $post['name'] = $author['name'];
                    $post['avatar_mime'] = $author['avatar_mime'] ?? null;
                }
            }

            $this->db->commit();
            return $posts;

        } catch (Exception $err) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $err->getMessage()]);
        }
    }

    public function getPostsByCommunity($params) {
        try {
            $this->db->beginTransaction();

            $userData = requireAuth();
            $communityId = filter_var($params['community_id'] ?? null, FILTER_VALIDATE_INT);

            if ($communityId <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid community ID' . $communityId]);
                exit;
            }

            $posts = $this->post->findPostsByCommunity($communityId);

            foreach ($posts as &$post) {
                if (!empty($post['image'])) {
                    $post['image'] = base64_encode($post['image']);
                }

                $post['likes'] = $this->like->countLikes($post['post_id']);
                $post['is_liked'] = $this->like->isLiked($userData['id'], $post['post_id']);
                $post['comments'] = $this->comment->countComments($post['post_id']);

                $community = $this->community->findCommunityById($post['community_id']);
                $post['name'] = $community['name'];
                $post['avatar_mime'] = $community['avatar_mime'] ?? null;
            }

            $this->db->commit();
            return $posts;

        } catch (Exception $err) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $err->getMessage()]);
        }
    }

    public function deletePostById($params) {
        $userData = requireAuth();
        $postId = filter_var($params['post_id'] ?? null, FILTER_VALIDATE_INT);

        if ($postId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid post ID']);
            exit;
        }

        $post = $this->post->findPostById($postId);

        if (!$post) {
            http_response_code(404);
            echo json_encode(['error' => 'Post not found']);
            exit;
        }

        if ($post['author_id'] !== $userData['id']) {
            http_response_code(403);
            echo json_encode(['error' => 'You are not allowed to delete this post']);
            exit;
        }

        $this->post->removePost($postId);
        return ['message' => 'Post deleted successfully'];
    }
}