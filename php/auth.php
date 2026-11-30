<?php

require_once __DIR__ . "/include/_bdie.php";
require_once __DIR__ . "/include/_connect.php";

header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    DieWithStatus("You must enter a username and password.", 400);
}

$username = trim((string) ($_POST['username'] ?? ''));
$user_password = (string) ($_POST['password'] ?? '');

if ($username === '' || $user_password === '') {
    DieWithStatus("You must enter a username and password.", 400);
}

$stmt = mysqli_prepare($connect, "SELECT `Password` FROM `Users` WHERE `UserName` = ? LIMIT 2");
if ($stmt === false) {
    error_log('Unable to prepare administrator authentication query.');
    DieWithStatus("Authentication is temporarily unavailable.", 500);
}

mysqli_stmt_bind_param($stmt, 's', $username);
if (!mysqli_stmt_execute($stmt)) {
    error_log('Unable to execute administrator authentication query.');
    DieWithStatus("Authentication is temporarily unavailable.", 500);
}

$result = mysqli_stmt_get_result($stmt);
if ($result === false) {
    error_log('Unable to read administrator authentication result.');
    DieWithStatus("Authentication is temporarily unavailable.", 500);
}

$user = mysqli_num_rows($result) === 1 ? mysqli_fetch_assoc($result) : null;
if ($user === null || !password_verify($user_password, (string) $user['Password'])) {
    DieWithStatus("Your username or password is incorrect.", 401);
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

session_regenerate_id(true);
$_SESSION['auth'] = true;

DieWithStatus("true", 200);