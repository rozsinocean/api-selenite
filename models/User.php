<?php

class User {
	public $user_id;
	public $email;
	public $name;
	public $background;
	public $avatar;
	public $birth;
	public $password;

	private $db;

	public function __construct($db) {
		$this->db = $db;
	}

	public function findAllUsers() {
		$stmt = $this->db->prepare("SELECT * FROM users");
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findUserbyId($id) {
		$stmt = $this->db->prepare("SELECT * FROM users WHERE user_id = :id");
        	$stmt->execute(['id' => $id]);

		return $stmt->fetch(PDO::FETCH_ASSOC);
	}

	public function findUserbyEmail($email) {
		$stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
		$stmt->execute(['email' => $email]);

		return $stmt->fetch(PDO::FETCH_ASSOC);
	}

	public function saveUserData($data) {
		if (isset($data['user_id'])) {
			$stmt = $this->db->prepare("
				UPDATE users
				SET
					name = :name,
					email = :email,
					birth = :birth,
					password = :password,
					background = :background,
					avatar = :avatar
				WHERE user_id = :user_id
			");
			$stmt->execute([
				'user_id' => $data['user_id'],
				'name' => $data['name'],
				'email' => $data['email'],
				'password' => password_hash($data['password'], PASSWORD_DEFAULT),
				'birth' => $data ['birth'] ?? null,
				'background' => $data['background'] ?? null,
				'avatar' => $data['avatar'] ?? null
			]);
		} else {
			$stmt = $this->db->prepare("
				INSERT INTO users (name, email, birth, password, background, avatar)
				VALUES (:name, :email, :birth, :password, :background, :avatar)
			");
			$stmt->execute([
				'name' => $data['name'],
				'email' => $data['email'],
				'password' => password_hash($data['password'], PASSWORD_DEFAULT),
				'birth' => $data ['birth'] ?? null,
				'background'=> $data['background'] ?? null,
				'avatar'=> $data['avatar'] ?? null
			]);
		}
	}

	public function removeUserData($id) {
		$stmt = $this->db->prepare("DELETE FROM users WHERE user_id = :user_id");
		$stmt->execute(['user_id' => $id]);
	}
}
