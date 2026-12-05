<?php
namespace Class_diagram_of_the_Logic_package;

use Class_diagram_of_the_Data_package\Database;
use Class_diagram_of_the_Data_package\User;

/**
 * Control class: registration, login, logout and the session.
 * @access public
 * @package Class_diagram_of_the_Logic_package
 */
class AuthController {
	/** @AttributeType Database */
	private $_db;

	public function __construct(Database $aDb) {
		$this->_db = $aDb;
	}

	public function getDb() { return $this->_db; }
	public function setDb(Database $aDb) { $this->_db = $aDb; }

	/** The sessions of the logged-in users (PHP keeps them in $_SESSION). */
	public function getSessions() {
		return $_SESSION;
	}

	/** Checks the registration data and returns a list of error messages. */
	public function validate($aFullName, $aEmail, $aPassword, $aConfirm) {
		$errors = array();
		if (trim($aFullName) === '') {
			$errors[] = 'Full name is required.';
		}
		if (!filter_var(trim($aEmail), FILTER_VALIDATE_EMAIL)) {
			$errors[] = 'Email address is not valid.';
		}
		if (strlen($aPassword) < 8) {
			$errors[] = 'Password must be at least 8 characters.';
		}
		if ($aPassword !== $aConfirm) {
			$errors[] = 'Password and confirmation do not match.';
		}
		return $errors;
	}

	/** Returns array(true, array()) on success or array(false, errors) on failure. */
	public function register($aFullName, $aEmail, $aPassword, $aConfirm) {
		$errors = $this->validate($aFullName, $aEmail, $aPassword, $aConfirm);
		if (empty($errors) && User::findByEmail($this->_db, trim($aEmail)) !== null) {
			$errors[] = 'This email is already registered.';
		}
		if (!empty($errors)) {
			return array(false, $errors);
		}
		User::create($this->_db, trim($aFullName), trim($aEmail), $aPassword);
		return array(true, array());
	}

	/** Returns true and starts the session when the email and password are correct. */
	public function login($aEmail, $aPassword) {
		$user = User::findByEmail($this->_db, trim($aEmail));
		if ($user === null || !$user->verifyPassword($aPassword)) {
			return false; // same answer for unknown email and wrong password
		}
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_regenerate_id(true);
		}
		$_SESSION['user_id'] = $user->getId();
		return true;
	}

	/** Returns the logged-in user, or null. */
	public function getUser() {
		if (empty($_SESSION['user_id'])) {
			return null;
		}
		return User::findById($this->_db, (int) $_SESSION['user_id']);
	}

	public function logout() {
		$_SESSION = array();
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_destroy();
		}
	}
}
?>
