<?php

require_once 'models/User.php';

class UserController {
	private $user;

	public function __construct($db) {
		$this->user = new User($db);
	}

	public function putUserData($params) {
		return $this->user->saveUserData($params);	
	}

	public function getAllUsers() {
		return $this->user->findAllUsers();
	}

	public function getUserById($params) {
		return $this->user->findUserById($params['user_id']);
	}
	
	public function deleteUserById($params) {
		return $this->user->removeUserData($params['user_id']);
	}
	
}
