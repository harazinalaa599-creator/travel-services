<?php
namespace Class_diagram_of_the_Data_package;

/**
 * Entity class: one account (customer or admin).
 * @access public
 * @package Class_diagram_of_the_Data_package
 */
class User {
	/** @AttributeType int */
	private $_id;
	/** @AttributeType String */
	private $_fullName;
	/** @AttributeType String */
	private $_email;
	/** @AttributeType String */
	private $_passwordHash;
	/** @AttributeType String */
	private $_role;

	public function __construct($aId = null, $aFullName = '', $aEmail = '', $aPasswordHash = '', $aRole = 'customer') {
		$this->_id = $aId;
		$this->_fullName = $aFullName;
		$this->_email = $aEmail;
		$this->_passwordHash = $aPasswordHash;
		$this->_role = $aRole;
	}

	public function getId() { return $this->_id; }
	public function setId($aId) { $this->_id = $aId; }
	public function getFullName() { return $this->_fullName; }
	public function setFullName($aFullName) { $this->_fullName = $aFullName; }
	public function getEmail() { return $this->_email; }
	public function setEmail($aEmail) { $this->_email = $aEmail; }
	public function getPasswordHash() { return $this->_passwordHash; }
	public function setPasswordHash($aPasswordHash) { $this->_passwordHash = $aPasswordHash; }
	public function getRole() { return $this->_role; }
	public function setRole($aRole) { $this->_role = $aRole; }

	/** Stores a new user. password_hash() adds a random salt automatically. */
	public static function create(Database $aDb, $aFullName, $aEmail, $aPassword) {
		$stmt = $aDb->connect()->prepare(
			'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
		);
		$stmt->execute(array($aFullName, strtolower($aEmail), password_hash($aPassword, PASSWORD_DEFAULT)));
	}

	/** Returns the user with this email, or null. */
	public static function findByEmail(Database $aDb, $aEmail) {
		$stmt = $aDb->connect()->prepare('SELECT * FROM users WHERE email = ?');
		$stmt->execute(array(strtolower($aEmail)));
		$row = $stmt->fetch();
		return $row ? self::fromRow($row) : null;
	}

	/** Returns the user with this id, or null. */
	public static function findById(Database $aDb, $aId) {
		$stmt = $aDb->connect()->prepare('SELECT * FROM users WHERE id = ?');
		$stmt->execute(array($aId));
		$row = $stmt->fetch();
		return $row ? self::fromRow($row) : null;
	}

	/** Compares a password with the stored hash. */
	public function verifyPassword($aPassword) {
		return password_verify($aPassword, $this->_passwordHash);
	}

	private static function fromRow($row) {
		return new User($row['id'], $row['full_name'], $row['email'], $row['password_hash'], $row['role']);
	}
}
?>
