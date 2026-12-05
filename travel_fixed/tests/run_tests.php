<?php
/** System tests for Register, Login and Search Services.  Run:  php tests/run_tests.php */
use Class_diagram_of_the_Data_package\Database;
use Class_diagram_of_the_Logic_package\AuthController;
use Class_diagram_of_the_Logic_package\ServiceController;

require __DIR__ . '/../autoload.php';

$dbFile = sys_get_temp_dir() . '/travel_test_' . uniqid() . '.db';
$db = new Database($dbFile);
$auth = new AuthController($db);
$services = new ServiceController($db);

$passed = 0;
$total = 0;
function check($id, $description, $condition) {
	global $passed, $total;
	$total++;
	if ($condition) {
		$passed++;
	}
	echo ($condition ? 'PASS' : 'FAIL') . '  ' . $id . '  ' . $description . PHP_EOL;
}

// ---- Register
list($ok) = $auth->register('Sara Ali', 'tc01@example.com', 'secret123', 'secret123');
check('TC01', 'Register with valid data', $ok === true);

list($ok, $errors) = $auth->register('Sara Ali', 'tc01@example.com', 'secret123', 'secret123');
check('TC02', 'Register with an email already used', $ok === false && in_array('This email is already registered.', $errors));

list($ok, $errors) = $auth->register('Sara Ali', 'tc03@example.com', 'abc', 'abc');
check('TC03', 'Register with a short password', $ok === false && in_array('Password must be at least 8 characters.', $errors));

list($ok, $errors) = $auth->register('Sara Ali', 'tc04@example.com', 'secret123', 'different1');
check('TC04', 'Register with different confirmation', $ok === false && in_array('Password and confirmation do not match.', $errors));

// ---- Login
$_SESSION = array();
check('TC05', 'Login with correct credentials', $auth->login('tc01@example.com', 'secret123') === true && $auth->getUser() !== null);

$_SESSION = array();
check('TC06', 'Login with wrong password', $auth->login('tc01@example.com', 'wrongpass1') === false && $auth->getUser() === null);

check('TC07', 'Login with unknown email', $auth->login('nobody@example.com', 'secret123') === false);

// ---- Search
$all = $services->search('', '');
check('TC08', 'Search with no filter lists all services', count($all) === 6);

$paris = $services->search('Paris', '');
check('TC09', 'Search keyword Paris', count($paris) === 1 && strpos($paris[0]->getName(), 'Paris') !== false);

check('TC10', 'Search keyword Moonbase finds nothing', count($services->search('Moonbase', '')) === 0);

$_SESSION = array();
check('TC11', 'No user when not logged in', $auth->getUser() === null);

echo PHP_EOL . "Passed $passed of $total" . PHP_EOL;
@unlink($dbFile);
exit($passed === $total ? 0 : 1);
