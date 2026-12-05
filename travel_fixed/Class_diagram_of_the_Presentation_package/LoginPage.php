<?php
namespace Class_diagram_of_the_Presentation_package;

/**
 * Boundary class: the login form.
 * @access public
 * @package Class_diagram_of_the_Presentation_package
 */
class LoginPage {
	/** @AttributeType String */
	private $_email;
	/** @AttributeType String */
	private $_password;

	public function getEmail() { return $this->_email; }
	public function setEmail($aEmail) { $this->_email = $aEmail; }
	public function getPassword() { return $this->_password; }
	public function setPassword($aPassword) { $this->_password = $aPassword; }

	/** Builds the HTML page. */
	public static function render($aError = null, $aNotice = null) {
		$err = $aError ? '<div class="error">' . Layout::e($aError) . '</div>' : '';
		$note = $aNotice ? '<p>' . Layout::e($aNotice) . '</p>' : '';
		$body = '<h2>Login</h2>' . $note . $err
			. '<form method="post" action="/login">'
			. '<label>Email</label><input name="email">'
			. '<label>Password</label><input type="password" name="password">'
			. '<button type="submit">Login</button></form>';
		return Layout::render('Login', $body);
	}
}
?>
