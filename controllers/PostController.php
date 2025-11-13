<?php

require_once 'utils/token.php';
require_once 'models/Post.php';

class PostController {
	private $post;

	public function __construct($db) {
		$this->post = new Post($db);
	}

	public function putPostData($data) {
		$userData = getAuthUser(TOKEN_SECRET);
		if (!$userData) {
			http_response_code(401);
			echo json_encode(['error' => 'Invalid or missing token']);
			exit;
		}

		$filteredData = [
			'post_id'      => $data['post_id'] ?? null,
			'author_id'    => $userData['id'],
			'community_id' => !empty($data['community_id']) ? filter_var($data['community_id'], FILTER_SANITIZE_NUMBER_INT) : null,
			'text'         => !empty($data['text']) ? filter_var($data['text'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
			'image'        => !empty($data['image']) ? base64_decode($data['image']) : null,
			'exclusive'    => isset($data['exclusive']) ? (int) $data['exclusive'] : 0,
		];

		if (empty($filteredData['text']) && empty($filteredData['image'])) {
			http_response_code(400);
			echo json_encode(['error' => "Post must have text or image." . $filteredData['text']]);
			exit;
		}

		$this->post->savePostData($filteredData);
		return ['message' => 'Post saved successfully'];
	}

	public function getAllPosts() {
		$userData = getAuthUser(TOKEN_SECRET);
		if (!$userData) {
			http_response_code(401);
			echo json_encode(['error' => 'Invalid or missing token']);
			exit;
		}
		
		$posts = $this->post->findAllPosts();
		foreach ($posts as &$post) {
    			if (!empty($post['image'])) {
        			$post['image'] = base64_encode($post['image']);
    			}
		}

		return $posts;
	}

	public function getPostById($params) {
		$userData = getAuthUser(TOKEN_SECRET);
		if (!$userData) {
			http_response_code(401);
			echo json_encode(['error' => 'Invalid or missing token']);
			exit;
		}

		return $this->post->findPostById($params['post_id']);
	}

	public function getPostsByAuthor($params) {
		$userData = getAuthUser(TOKEN_SECRET);
		if (!$userData) {
			http_response_code(401);
			echo json_encode(['error' => 'Invalid or missing token']);
			exit;
		}

		return $this->post->findPostsByAuthor($params['author_id']);
	}

	public function deletePostById($params) {
		$userData = getAuthUser(TOKEN_SECRET);
		if (!$userData) {
			http_response_code(401);
			echo json_encode(['error' => 'Invalid or missing token']);
			exit;
		}

		$post = $this->post->findPostById($params['post_id']);
		if (!$post) {
			http_response_code(404);
			echo json_encode(['error' => 'Post not found']);
			exit;
		}

		// Prevent users from deleting others’ posts
		if ($post['author_id'] !== $userData['id']) {
			http_response_code(403);
			echo json_encode(['error' => 'You are not allowed to delete this post']);
			exit;
		}

		$this->post->removePost($params['post_id']);
		return ['message' => 'Post deleted successfully'];
	}
}

