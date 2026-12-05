<?php
namespace Class_diagram_of_the_Presentation_package;

/**
 * Boundary class: the registration form.
 * @access public
 * @package Class_diagram_of_the_Presentation_package
 */
class RegisterPage {
	/** @AttributeType String */
	private $_fullName;
	/** @AttributeType String */
	private $_email;
	/** @AttributeType String */
	private $_password;

	public function getFullName() { return $this->_fullName; }
	public function setFullName($aFullName) { $this->_fullName = $aFullName; }
	public function getEmail() { return $this->_email; }
	public function setEmail($aEmail) { $this->_email = $aEmail; }
	public function getPassword() { return $this->_password; }
	public function setPassword($aPassword) { $this->_password = $aPassword; }

	/** Builds the HTML page. $aErrors is a list of messages, $aValues the data the user typed. */
	public static function render($aErrors = array(), $aValues = array()) {
		$err = '';
		foreach ($aErrors as $e) {
			$err .= '<div class="error">' . Layout::e($e) . '</div>';
		}
		$name = Layout::e(isset($aValues['full_name']) ? $aValues['full_name'] : '');
		$email = Layout::e(isset($aValues['email']) ? $aValues['email'] : '');
		$body = '<h2>Create an account</h2>' . $err
			. '<form method="post" action="/register">'
			. '<label>Full name</label><input name="full_name" value="' . $name . '">'
			. '<label>Email</label><input name="email" value="' . $email . '">'
			. '<label>Password</label><input type="password" name="password">'
			. '<label>Confirm password</label><input type="password" name="confirm">'
			. '<button type="submit">Register</button></form>';
		return Layout::render('Register', $body);
	}
}
?>
