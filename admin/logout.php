<?php
declare(strict_types=1);

require_once __DIR__ . '/../php/include/admin.php';

startAdminSession();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyAdminCsrfToken()) {
    http_response_code(403);
    exit('Invalid logout request.');
}

$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 42000,
    'path' => $cookie['path'],
    'domain' => $cookie['domain'],
    'secure' => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'] ?? 'Lax',
]);
session_destroy();

header('Location: /admin/login');
exit;
