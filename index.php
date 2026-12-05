<?php
/**
 * Travel Services Web Application - entry point (plain PHP, no framework).
 * Run:  php -S 127.0.0.1:8000 index.php
 */
use Class_diagram_of_the_Data_package\Database;
use Class_diagram_of_the_Logic_package\AuthController;
use Class_diagram_of_the_Logic_package\ServiceController;
use Class_diagram_of_the_Presentation_package\LoginPage;
use Class_diagram_of_the_Presentation_package\RegisterPage;
use Class_diagram_of_the_Presentation_package\SearchPage;

require __DIR__ . '/autoload.php';
ini_set('session.cookie_httponly', '1');
session_start();

$db = new Database();
$auth = new AuthController($db);
$services = new ServiceController($db);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

function redirect($url) {
	header('Location: ' . $url, true, 303);
	exit;
}

function field($name) {
	return isset($_POST[$name]) ? $_POST[$name] : '';
}

if ($path === '/') {
	redirect('/login');
} elseif ($path === '/register' && $method === 'GET') {
	echo RegisterPage::render();
} elseif ($path === '/register' && $method === 'POST') {
	list($ok, $errors) = $auth->register(field('full_name'), field('email'), field('password'), field('confirm'));
	if ($ok) {
		redirect('/login?msg=' . urlencode('Account created. Please login.'));
	}
	echo RegisterPage::render($errors, $_POST);
} elseif ($path === '/login' && $method === 'GET') {
	echo LoginPage::render(null, isset($_GET['msg']) ? $_GET['msg'] : null);
} elseif ($path === '/login' && $method === 'POST') {
	if ($auth->login(field('email'), field('password'))) {
		redirect('/services');
	}
	echo LoginPage::render('Invalid email or password.');
} elseif ($path === '/logout') {
	$auth->logout();
	redirect('/login');
} elseif ($path === '/services') {
	$user = $auth->getUser();
	if ($user === null) {
		redirect('/login');
	}
	$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
	$category = isset($_GET['category']) ? $_GET['category'] : '';
	echo SearchPage::render($user, $services->search($keyword, $category), $keyword, $category);
} else {
	http_response_code(404);
	echo '<h1>404 Not found</h1>';
}
