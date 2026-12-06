<?php
require_once __DIR__ . '/../includes/db.php';

$isAdmin = isset($_GET['admin']) && $_GET['admin'] === '1';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

header('Location: ' . ($isAdmin ? 'admin_login.php' : '../index.php'));
exit;
