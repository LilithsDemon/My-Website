<?php
declare(strict_types=1);

include_once("./php/include/_bdie.php");
include_once("./php/include/_execute.php");
include_once("./php/include/project_blog.php");

$projects = getVisibleProjects();
$project_slugs = getProjectSlugs($projects);
$slug = trim((string) ($_GET['slug'] ?? ''));
$project = null;

foreach ($projects as $index => $candidate) {
    if ($project_slugs[$index] === $slug) {
        $project = $candidate;
        break;
    }
}

if ($project === null) {
    DieWithStatus('Project not found', 404);
}

$full_description = trim((string) ($project['ProjectFullDesc'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= projectBlogEscape((string) $project['ProjectSmallDesc']) ?>">
    <title><?= projectBlogEscape((string) $project['ProjectName']) ?> — Project Notes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/index.php#top" aria-label="Lucy Gardener, home">
            <span class="brand-mark">LG</span>
            <span>Lucy Gardener</span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span></span><span></span>
            <span class="sr-only">Toggle menu</span>
        </button>
        <nav id="primary-navigation" aria-label="Primary navigation">
            <a href="/projects" aria-current="page">Work</a>
            <a href="/index.php#about">About</a>
            <a href="/index.php#contact">Contact</a>
        </nav>
    </header>

    <main class="project-article">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="/projects">~/work/notes</a>
            <span aria-hidden="true">/</span>
            <span><?= projectBlogEscape((string) $project['ProjectName']) ?></span>
        </nav>

        <article>
            <header class="article-header">
                <p class="kicker"><?= projectBlogEscape((string) $project['Category']) ?> · Project notes</p>
                <h1><?= projectBlogEscape((string) $project['ProjectName']) ?></h1>
                <p class="article-summary"><?= projectBlogEscape((string) $project['ProjectSmallDesc']) ?></p>
            </header>

            <div class="article-body">
                <?php if ($full_description !== ''): ?>
                    <?= renderProjectMarkdown($full_description) ?>
                <?php else: ?>
                    <p><?= projectBlogEscape((string) $project['ProjectSmallDesc']) ?></p>
                    <h2>What I learned</h2>
                    <p><?= projectBlogEscape((string) $project['ProjectSmallLearn']) ?></p>
                    <p class="article-empty-note">Add a longer write-up in this project’s <code>ProjectFullDesc</code> field. It supports Markdown headings, paragraphs, lists, links, emphasis, and inline code.</p>
                <?php endif; ?>
            </div>

            <aside class="article-lesson">
                <p class="kicker">Takeaway</p>
                <p><?= projectBlogEscape((string) $project['ProjectSmallLearn']) ?></p>
            </aside>

            <div class="article-links">
                <?php if (!empty($project['ProjectLink'])): ?>
                    <a class="button button-secondary" href="<?= projectBlogEscape((string) $project['ProjectLink']) ?>" target="_blank" rel="noopener noreferrer">Visit project <span aria-hidden="true">↗</span></a>
                <?php endif; ?>
                <?php if (!empty($project['Github'])): ?>
                    <a class="button button-secondary" href="<?= projectBlogEscape((string) $project['Github']) ?>" target="_blank" rel="noopener noreferrer">View source <span aria-hidden="true">↗</span></a>
                <?php endif; ?>
            </div>
        </article>
    </main>

    <footer>
        <a class="brand" href="/index.php#top"><span class="brand-mark">LG</span><span>Lucy Gardener</span></a>
        <p>© <?= date('Y') ?> Lucy Gardener</p>
        <a href="/projects" class="back-to-top">All project notes ↑</a>
    </footer>
    <script src="/js/script.js"></script>
</body>
</html>
