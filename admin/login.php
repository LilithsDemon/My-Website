<?php
declare(strict_types=1);

require_once __DIR__ . '/../php/include/admin.php';

startAdminSession();
if (($_SESSION['auth'] ?? false) === true || ($_SESSION['auth'] ?? false) === 'true') {
    header('Location: /admin/projects');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Lucy Gardener</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <main class="admin-login">
        <a class="brand" href="/index.php"><span class="brand-mark">LG</span><span>Lucy Gardener</span></a>
        <section class="admin-panel">
            <p class="kicker">~/admin/login</p>
            <h1>Welcome back.</h1>
            <p>Sign in to manage your project portfolio.</p>
            <form id="admin-login-form" action="/php/auth.php" method="post">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username" required>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                <p id="login-status" class="admin-message" role="status" hidden></p>
                <button class="button button-primary" type="submit">Sign in <span aria-hidden="true">→</span></button>
            </form>
        </section>
    </main>
    <script src="/js/admin-login.js"></script>
</body>
</html>
