<?php

require_once 'utils/token.php';
require_once 'models/Post.php';
require_once 'models/Like.php';

class PostController {
	private $db;
	private $post;
	private $like;

	public function __construct($db) {
		$this->db = $db;
		$this->post = new Post($db);
		$this->like = new Like($db);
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
		try {
			$this->db->beginTransaction();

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

				$post['likes'] = $this->like->countLikes($post['post_id']);
			$post['is_liked'] = $this->like->isLiked($userData['id'], $post['post_id']);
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

			$userData = getAuthUser(TOKEN_SECRET);
			if (!$userData) {
				http_response_code(401);
				echo json_encode(['error' => 'Invalid or missing token']);
				exit;
			}

			$postId = (int)$params['post_id'];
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

			$userData = getAuthUser(TOKEN_SECRET);
			if (!$userData) {
				http_response_code(401);
				echo json_encode(['error' => 'Invalid or missing token']);
				exit;
			}

			$authorId = (int)$params['author_id'];
			$posts = $this->post->findPostsByAuthor($authorId);

			foreach ($posts as &$post) {
				if (!empty($post['image'])) {
					$post['image'] = base64_encode($post['image']);
				}

				$post['likes'] = $this->like->countLikes($post['post_id']);
				$post['is_liked'] = $this->like->isLiked($userData['id'], $post['post_id']);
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