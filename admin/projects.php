<?php
declare(strict_types=1);

require_once __DIR__ . '/../php/include/admin.php';
require_once __DIR__ . '/../php/include/_connect.php';

requireAdmin();
$csrfToken = adminCsrfToken();
$message = '';
$messageType = '';
$editingId = trim((string) ($_GET['id'] ?? ''));
$project = null;
$projects = [];
$primaryKey = '';

try {
    $primaryKey = getProjectPrimaryKey($connect);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyAdminCsrfToken()) {
            http_response_code(403);
            throw new RuntimeException('Your session token expired. Refresh the page and try again.');
        }

        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'delete') {
            $id = trim((string) ($_POST['id'] ?? ''));
            if ($id === '') {
                throw new RuntimeException('Select a project to delete.');
            }

            executeAdminStatement(
                $connect,
                "DELETE FROM `Projects` WHERE `" . $primaryKey . "` = ?",
                's',
                [$id]
            );
            header('Location: /admin/projects?status=deleted');
            exit;
        }

        if ($action !== 'create' && $action !== 'update') {
            throw new RuntimeException('Choose a valid project action.');
        }

        $values = [
            trim((string) ($_POST['ProjectName'] ?? '')),
            trim((string) ($_POST['ProjectSmallDesc'] ?? '')),
            trim((string) ($_POST['ProjectSmallLearn'] ?? '')),
            trim((string) ($_POST['ProjectFullDesc'] ?? '')),
            trim((string) ($_POST['Category'] ?? '')),
            trim((string) ($_POST['ProjectLink'] ?? '')),
            trim((string) ($_POST['Github'] ?? '')),
            isset($_POST['Display']) ? 1 : 0,
        ];

        if ($values[0] === '') {
            throw new RuntimeException('Project name is required.');
        }

        if ($action === 'create') {
            executeAdminStatement(
                $connect,
                "INSERT INTO `Projects` (`ProjectName`, `ProjectSmallDesc`, `ProjectSmallLearn`, `ProjectFullDesc`, `Category`, `ProjectLink`, `Github`, `Display`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                'sssssssi',
                $values
            );
            header('Location: /admin/projects?status=created');
            exit;
        }

        $editingId = trim((string) ($_POST['id'] ?? ''));
        if ($editingId === '') {
            throw new RuntimeException('Select a project to update.');
        }

        $values[] = $editingId;
        executeAdminStatement(
            $connect,
            "UPDATE `Projects` SET `ProjectName` = ?, `ProjectSmallDesc` = ?, `ProjectSmallLearn` = ?, `ProjectFullDesc` = ?, `Category` = ?, `ProjectLink` = ?, `Github` = ?, `Display` = ? WHERE `" . $primaryKey . "` = ?",
            'sssssssis',
            $values
        );
        header('Location: /admin/projects/edit/' . rawurlencode($editingId) . '?status=updated');
        exit;
    }

    $projects = loadAdminProjects($connect);
    if ($editingId !== '') {
        $project = loadAdminProject($connect, $primaryKey, $editingId);
        if ($project === null) {
            http_response_code(404);
            $message = 'That project could not be found.';
            $messageType = 'error';
        }
    }
} catch (RuntimeException $exception) {
    error_log('Admin project manager: ' . $exception->getMessage());
    $message = $exception->getMessage();
    $messageType = 'error';
}

$statusMessages = [
    'created' => 'Project created.',
    'updated' => 'Project updated.',
    'deleted' => 'Project deleted.',
];
$status = (string) ($_GET['status'] ?? '');
if (isset($statusMessages[$status])) {
    $message = $statusMessages[$status];
    $messageType = 'success';
}

$formValues = $project ?? [
    'ProjectName' => '',
    'ProjectSmallDesc' => '',
    'ProjectSmallLearn' => '',
    'ProjectFullDesc' => '',
    'Category' => '',
    'ProjectLink' => '',
    'Github' => '',
    'Display' => 1,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects — Lucy Gardener</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/index.php"><span class="brand-mark">LG</span><span>Lucy Gardener</span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span></span><span></span>
            <span class="sr-only">Toggle menu</span>
        </button>
        <nav id="primary-navigation" aria-label="Admin navigation">
            <a href="/admin/projects">Projects</a>
            <a href="/projects">View site</a>
            <form class="admin-logout-form" action="/admin/logout" method="post">
                <input type="hidden" name="csrf_token" value="<?= adminEscape($csrfToken) ?>">
                <button type="submit">Log out</button>
            </form>
        </nav>
    </header>

    <main class="admin-dashboard">
        <div class="admin-dashboard-heading">
            <div>
                <p class="kicker">~/admin/projects</p>
                <h1>Project manager</h1>
            </div>
            <a class="button button-secondary" href="/admin/projects">+ New project</a>
        </div>

        <?php if ($message !== ''): ?>
            <p class="admin-message <?= adminEscape($messageType) ?>" role="<?= $messageType === 'error' ? 'alert' : 'status' ?>"><?= adminEscape($message) ?></p>
        <?php endif; ?>

        <div class="admin-project-layout">
            <section class="admin-panel admin-project-form">
                <p class="kicker"><?= $project === null ? 'new_project.md' : 'edit_project.md' ?></p>
                <h2><?= $project === null ? 'Create a project' : 'Edit project' ?></h2>
                <form method="post" action="<?= $project === null ? '/admin/projects' : '/admin/projects/edit/' . rawurlencode($editingId) ?>">
                    <input type="hidden" name="csrf_token" value="<?= adminEscape($csrfToken) ?>">
                    <input type="hidden" name="action" value="<?= $project === null ? 'create' : 'update' ?>">
                    <?php if ($project !== null): ?>
                        <input type="hidden" name="id" value="<?= adminEscape($editingId) ?>">
                    <?php endif; ?>

                    <label for="ProjectName">Project name</label>
                    <input id="ProjectName" name="ProjectName" type="text" maxlength="255" required value="<?= adminEscape((string) $formValues['ProjectName']) ?>">

                    <label for="Category">Category / technologies</label>
                    <input id="Category" name="Category" type="text" maxlength="255" value="<?= adminEscape((string) $formValues['Category']) ?>">

                    <label for="ProjectSmallDesc">Short description</label>
                    <textarea id="ProjectSmallDesc" name="ProjectSmallDesc" rows="3"><?= adminEscape((string) $formValues['ProjectSmallDesc']) ?></textarea>

                    <label for="ProjectSmallLearn">What I learned</label>
                    <textarea id="ProjectSmallLearn" name="ProjectSmallLearn" rows="3"><?= adminEscape((string) $formValues['ProjectSmallLearn']) ?></textarea>

                    <label for="ProjectFullDesc">Full project write-up (Markdown)</label>
                    <textarea id="ProjectFullDesc" name="ProjectFullDesc" rows="12" placeholder="# Project overview&#10;&#10;Write your project story in Markdown..."><?= adminEscape((string) $formValues['ProjectFullDesc']) ?></textarea>

                    <label for="ProjectLink">Project website URL</label>
                    <input id="ProjectLink" name="ProjectLink" type="url" value="<?= adminEscape((string) $formValues['ProjectLink']) ?>">

                    <label for="Github">GitHub URL</label>
                    <input id="Github" name="Github" type="url" value="<?= adminEscape((string) $formValues['Github']) ?>">

                    <label class="admin-checkbox">
                        <input type="checkbox" name="Display" value="1" <?= !empty($formValues['Display']) ? 'checked' : '' ?>>
                        Show this project on the public site
                    </label>

                    <button class="button button-primary" type="submit"><?= $project === null ? 'Create project' : 'Save changes' ?> <span aria-hidden="true">→</span></button>
                </form>
            </section>

            <section class="admin-panel admin-project-list">
                <p class="kicker">projects/</p>
                <h2>All projects <span><?= count($projects) ?></span></h2>
                <?php if ($projects === []): ?>
                    <p class="admin-empty">No projects yet. Create your first one using the form.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($projects as $listedProject): ?>
                            <?php $listedId = (string) $listedProject[$primaryKey]; ?>
                            <li>
                                <div>
                                    <a class="admin-project-name" href="/admin/projects/edit/<?= rawurlencode($listedId) ?>"><?= adminEscape((string) $listedProject['ProjectName']) ?></a>
                                    <span class="admin-project-visibility"><?= !empty($listedProject['Display']) ? 'Published' : 'Hidden' ?></span>
                                </div>
                                <div class="admin-project-actions">
                                    <a href="/admin/projects/edit/<?= rawurlencode($listedId) ?>">Edit</a>
                                    <form method="post" action="/admin/projects">
                                        <input type="hidden" name="csrf_token" value="<?= adminEscape($csrfToken) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= adminEscape($listedId) ?>">
                                        <button type="submit" onclick="return confirm('Delete this project? This cannot be undone.');">Delete</button>
                                    </form>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </main>
    <script src="/js/script.js"></script>
</body>
</html>
