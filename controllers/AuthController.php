<?php

require_once 'utils/token.php';
require_once 'Models/User.php';

class AuthController {
	private $user;

	public function __construct($db) {
		$this->user = new User($db);
	}

	public function register($data) {
		$filteredData = [
			'name' => filter_var($data['name'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
			'email' => filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL),
			'password' => $data['password'] ?? '',
			'birth' => !empty($data['birth']) ? filter_var($data['birth'], FILTER_SANITIZE_FULL_SPECIAL_CHARS) : null,
			'background' => !empty($data['background']) ? base64_decode($data['background']) : null,
			'avatar' => !empty($data['avatar']) ? base64_decode($data['avatar']) : null,
		];
		
		if (strlen($filteredData['password']) < 6) {
			http_response_code(400);
			echo json_encode(['error' => 'Password must be at least 6 characters long.']);
			exit;
		}

		if (empty($filteredData['email']) || empty($filteredData['password']) || empty($filteredData['name'])) {
			http_response_code(400);
			echo json_encode(['error' => 'Name, email, and password are required.']);
			exit;
		}
		
		$this->user->saveUserData($filteredData);
		return ['message' => 'User registered successfully'];
	}

	public function login($data) {
		$email = filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL);
		$userFound = $this->user->findUserByEmail($email);

		if (!$userFound || !password_verify($data['password'] ?? '', $userFound['password'])) {
			http_response_code(400);
			echo json_encode(['error' => 'Email and password are required.']);
			exit;
		}

		$payload = ['id' => $userFound['user_id'], 'email' => $email];
		$token = generateToken($payload, TOKEN_SECRET);

		return ['token' => $token, 'user' => ['user_id' => $userFound['user_id'], 'name' => $userFound['name']]];
	}

	public function verify() {
    		$userData = getAuthUser(TOKEN_SECRET);

    		if (!$userData) {
        		http_response_code(401);
        		echo json_encode(['error' => 'Invalid or missing token']);
        		exit;
    		}

    		$userFound = $this->user->findUserById($userData['id']);

		return [
			'user_id' => $userFound['user_id'],
			'name' => $userFound['name'],
			'avatar' => $userFound['avatar'] ?? null,
			'avatar_mime' => $userFound['avatar_mime'] ?? null,
			'is_admin' => $userFound['is_admin']
		];
    	}
}