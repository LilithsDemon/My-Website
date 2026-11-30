<?php

function startAdminSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

function requireAdmin(): void
{
    startAdminSession();
    if (($_SESSION['auth'] ?? false) !== true && ($_SESSION['auth'] ?? false) !== 'true') {
        header('Location: /admin/login');
        exit;
    }
}

function adminEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function adminCsrfToken(): string
{
    startAdminSession();
    if (!isset($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf'];
}

function verifyAdminCsrfToken(): bool
{
    startAdminSession();
    $submitted = (string) ($_POST['csrf_token'] ?? '');
    $stored = (string) ($_SESSION['admin_csrf'] ?? '');

    return $stored !== '' && hash_equals($stored, $submitted);
}

function getProjectPrimaryKey(mysqli $connect): string
{
    $result = mysqli_query($connect, "SHOW KEYS FROM `Projects` WHERE `Key_name` = 'PRIMARY'");
    if ($result === false) {
        throw new RuntimeException('Unable to inspect project table keys.');
    }

    $keys = mysqli_fetch_all($result, MYSQLI_ASSOC);
    if (count($keys) !== 1 || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) $keys[0]['Column_name'])) {
        throw new RuntimeException('The Projects table must have a single-column primary key to edit projects.');
    }

    return (string) $keys[0]['Column_name'];
}

function executeAdminStatement(mysqli $connect, string $sql, string $types, array $values): bool
{
    $stmt = mysqli_prepare($connect, $sql);
    if ($stmt === false) {
        throw new RuntimeException('Unable to prepare project update.');
    }

    if ($values !== [] && !mysqli_stmt_bind_param($stmt, $types, ...$values)) {
        throw new RuntimeException('Unable to bind project update values.');
    }

    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException('Unable to save project changes.');
    }

    return true;
}

function loadAdminProject(mysqli $connect, string $primaryKey, string $id): ?array
{
    $sql = "SELECT * FROM `Projects` WHERE `" . $primaryKey . "` = ? LIMIT 1";
    $stmt = mysqli_prepare($connect, $sql);
    if ($stmt === false) {
        throw new RuntimeException('Unable to prepare project lookup.');
    }

    mysqli_stmt_bind_param($stmt, 's', $id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException('Unable to load project.');
    }

    $result = mysqli_stmt_get_result($stmt);
    $project = $result ? mysqli_fetch_assoc($result) : null;

    return $project ?: null;
}

function loadAdminProjects(mysqli $connect): array
{
    $result = mysqli_query($connect, "SELECT * FROM `Projects` ORDER BY `ProjectName`");
    if ($result === false) {
        throw new RuntimeException('Unable to load projects.');
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
