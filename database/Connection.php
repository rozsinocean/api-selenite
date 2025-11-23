<?php
require_once 'config.php';
class Connection{
	protected $db;

	private $host;
	private $user;
	private $password;
	private $dbname;

	public function __construct() {
		$this->host = HOST;
		$this->user = USER;
		$this->password = PASSWORD;
		$this->dbname = DBNAME;
	}

	public function connect() {
		$this->db = null;

		try {
			$pdo = new PDO("mysql:host=$this->host;dbname=$this->dbname", $this->user, $this->password);
			$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$this->db = $pdo;

			return $this->db;
		} catch (PDOException $e) {
			die("Connection failed: " . $e->getMessage());
		}
	}
}
?>