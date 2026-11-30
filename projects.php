<?php
declare(strict_types=1);

include_once("./php/include/_bdie.php");
include_once("./php/include/_execute.php");
include_once("./php/include/project_blog.php");

$projects = getVisibleProjects();
$project_slugs = getProjectSlugs($projects);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Project notes and detailed write-ups by Lucy Gardener.">
    <title>Project Notes — Lucy Gardener</title>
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

    <main class="blog-index">
        <section class="blog-intro">
            <p class="kicker">~/work/notes</p>
            <h1>Project notes<span>.</span></h1>
            <p>Experiments, decisions, challenges, and lessons from the things I build.</p>
        </section>

        <section class="blog-list" id="projects" aria-label="All projects">
            <?php foreach ($projects as $index => $project): ?>
                <article class="blog-card">
                    <a class="blog-card-link" href="/projects/<?= urlencode($project_slugs[$index]) ?>">
                        <span class="blog-card-number"><?= projectBlogEscape(sprintf('%02d', $index + 1)) ?></span>
                        <div class="blog-card-main">
                            <p class="project-category"><?= projectBlogEscape((string) $project['Category']) ?></p>
                            <h2><?= projectBlogEscape((string) $project['ProjectName']) ?></h2>
                            <p><?= projectBlogEscape((string) $project['ProjectSmallDesc']) ?></p>
                            <span class="blog-card-cta">Read project notes <span aria-hidden="true">↗</span></span>
                        </div>
                        <span class="blog-card-arrow" aria-hidden="true">↗</span>
                    </a>
                </article>
            <?php endforeach; ?>
            <?php if ($projects === []): ?>
                <p class="blog-empty">No published projects yet. Check back soon.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <a class="brand" href="/index.php#top"><span class="brand-mark">LG</span><span>Lucy Gardener</span></a>
        <p>© <?= date('Y') ?> Lucy Gardener</p>
        <a href="/index.php#top" class="back-to-top">Back to home ↑</a>
    </footer>
    <script src="/js/script.js"></script>
</body>
</html>
