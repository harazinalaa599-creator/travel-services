<?php
namespace Class_diagram_of_the_Presentation_package;

/** The common HTML frame (header and style) used by every page. */
class Layout {
	/** Escapes text so it is safe to print inside HTML. */
	public static function e($aText) {
		return htmlspecialchars((string) $aText, ENT_QUOTES, 'UTF-8');
	}

	public static function render($aTitle, $aBody, $aUser = null) {
		if ($aUser) {
			$nav = 'Hello, ' . self::e($aUser->getFullName()) . ' <a href="/services">Services</a> <a href="/logout">Logout</a>';
		} else {
			$nav = '<a href="/login">Login</a><a href="/register">Register</a>';
		}
		$css = <<<'CSS'
body{font-family:Arial,sans-serif;background:#f4f6fa;margin:0}
header{background:#1f3a5f;color:#fff;padding:14px 24px;display:flex;justify-content:space-between}
header a{color:#fff;margin-left:16px;text-decoration:none}
main{max-width:760px;margin:24px auto;background:#fff;padding:24px;border-radius:8px}
label{display:block;margin-top:12px;font-weight:bold}
input,select{width:100%;padding:8px;margin-top:4px;box-sizing:border-box}
button{margin-top:16px;padding:10px 18px;background:#1f3a5f;color:#fff;border:0;border-radius:4px;cursor:pointer}
.error{background:#fde8e8;color:#9b1c1c;padding:8px 12px;margin-top:8px;border-radius:4px}
table{width:100%;border-collapse:collapse;margin-top:16px}
th,td{border:1px solid #ccc;padding:8px;text-align:left}
th{background:#e8eef7}
CSS;
		return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>' . self::e($aTitle)
			. '</title><style>' . $css . '</style></head><body><header><strong>Travel Services</strong><nav>'
			. $nav . '</nav></header><main>' . $aBody . '</main></body></html>';
	}
}
?>
