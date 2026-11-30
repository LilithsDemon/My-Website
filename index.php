<?php
declare(strict_types=1);

include_once("./php/include/_bdie.php");
include_once("./php/include/_execute.php");
include_once("./php/include/project_blog.php");

$project_colours = ['lime', 'violet', 'orange', 'blue', 'pink'];


$status = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $website = trim((string) ($_POST['website'] ?? '')); // Honeypot

    if ($website !== '') {
        $status = 'success';
    } elseif ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = 'error';
    } else {
        $to = 'hello@example.com';
        $subject = 'Portfolio enquiry from ' . preg_replace('/[^a-zA-Z0-9 _.-]/', '', $name);
        $body = "Name: {$name}\nEmail: {$email}\n\n{$message}";
        $headers = "From: Portfolio <no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ">\r\nReply-To: {$email}";
        $status = @mail($to, $subject, $body, $headers) ? 'success' : 'email_unavailable';
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Lucy Gardener — developer portfolio featuring selected projects and the lessons behind them.">
    <title>Lucy Gardener — Developer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="./css/styles.css">
</head>

<body>
    <header class="site-header">
        <a class="brand" href="#top" aria-label="Lucy Gardener, back to top">
            <span class="brand-mark">LG</span>
            <span>Lucy Gardener</span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span></span><span></span>
            <span class="sr-only">Toggle menu</span>
        </button>
        <nav id="primary-navigation" aria-label="Primary navigation">
            <a href="#work">Work</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <main id="top">
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span></span><span class="prompt-prefix">lucy@portfolio:~$</span> open_to_work</p>
                <h1 id="hero-title">Building useful things,<br><em>one project at a time.</em></h1>
                <p class="hero-intro">Hi, I’m Lucy — a developer who enjoys turning complex problems into thoughtful,
                    practical software.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#work">Explore my work <span aria-hidden="true">↘</span></a>
                    <a class="button button-secondary" href="#">Get my resume <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="#contact">Let’s talk <span aria-hidden="true">→</span></a>
                </div>
            </div>
            <div class="hero-art" aria-label="Decorative geometric portrait">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="portrait-card">
                    <span class="portrait-code">&lt;developer<br>&nbsp;&nbsp;learning="always" /&gt;</span>
                    <div class="portrait-face">
                        <div class="face-hair"></div>
                        <div class="face-eye left"></div>
                        <div class="face-eye right"></div>
                    </div>
                </div>
                <div class="terminal-note" aria-label="Terminal profile summary">
                    <div class="terminal-note-bar"><span></span><span></span><span></span><span>profile.txt</span></div>
                    <p><b>$</b> whoami</p>
                    <p class="terminal-output">developer / lifelong learner</p>
                </div>
            </div>
        </section>

        <section class="work" id="work" aria-labelledby="work-title">
            <?php
            $get_project_data = getVisibleProjects();
            $project_slugs = getProjectSlugs($get_project_data);
            ?>
            <div class="section-heading">
                <div>
                    <p class="kicker">~/work</p>
                    <h2 id="work-title">Things I’ve made</h2>
                </div>
                <p>
                    <?= count($get_project_data) ?> projects / always growing
                </p>
            </div>

            <div class="project-list">
                <?php
                $project_number = 1;
                $i = 0;
                foreach ($get_project_data as $project_index => $project): ?>
                    <article class="project <?= e($project_colours[$i]) ?>">
                        <div class="project-visual">
                            <span class="project-number"><?= e(sprintf('%02d', $project_number)) ?></span>
                            <div class="visual-window">
                                <div class="window-bar"><i></i><i></i><i></i><span class="window-title">terminal —
                                        <?= e(sprintf('%02d', $project_number)) ?></span></div>
                                <div class="window-content">
                                    <span class="terminal-command"><b>$</b> ./run-project</span>
                                    <span class="terminal-output">><?= e($project['ProjectName']) ?></span>
                                    <span class="window-line"></span>
                                    <span class="terminal-output complete">process complete <b>[ok]</b></span>
                                </div>
                            </div>
                        </div>
                        <div class="project-content">
                            <p class="project-category"><?= e($project['Category']) ?></p>
                            <h3><a class="project-title-link" href="/projects/<?= urlencode($project_slugs[$project_index]) ?>"><?= e($project['ProjectName']) ?></a></h3>
                            <p class="project-description"><?= e($project['ProjectSmallDesc']) ?></p>
                            <div class="lesson">
                                <span>What I learned</span>
                                <p><?= e($project['ProjectSmallLearn']) ?></p>
                            </div>
                            <a class="project-link" href="/projects/<?= urlencode($project_slugs[$project_index]) ?>">Read project notes <span aria-hidden="true">→</span></a>
                            <?php
                            if ($project['ProjectLink'] !== null && $project['ProjectLink'] !== '') {
                                ?>
                                <a class="project-link" href="<?= e($project['ProjectLink']) ?>" target="_blank"
                                    rel="noopener noreferrer">View website <span aria-hidden="true">↗</span></a>
                                <?php
                            }
                            if ($project['Github'] !== null && $project['Github'] !== '') {
                                ?>
                                <a class="project-link" href="<?= e($project['Github']) ?>" target="_blank"
                                    rel="noopener noreferrer">View github <span aria-hidden="true">↗</span></a>
                                <?php
                            }
                            ?>
                        </div>
                    </article>
                    <?php
                    $project_number++;
                    $i++;
                    if ($i >= count($project_colours)) {
                        $i = 0;
                    }
                endforeach; ?>
            </div>
            <a class="all-projects-link" href="/projects">Browse all project notes <span aria-hidden="true">↗</span></a>
        </section>

        <section class="about" id="about" aria-labelledby="about-title">
            <p class="kicker">~/about</p>
            <div class="about-grid">
                <h2 id="about-title">Curious by nature.<br>Deliberate by practice.</h2>
                <div>
                    <p>I’m drawn to the full process of building software: understanding the problem, learning the right
                        tools, and shaping a clear solution.</p>
                    <p>Every project is a chance to improve—technically and creatively. I’m currently looking for
                        opportunities to contribute, learn, and grow alongside a team.</p>
                </div>
            </div>
        </section>

        <section class="contact" id="contact" aria-labelledby="contact-title">
            <div class="contact-copy">
                <p class="kicker">~/contact</p>
                <h2 id="contact-title">Have a project<br>in mind?</h2>
                <p>I’d love to hear what you’re working on. Send a message and let’s start a conversation.</p>
                <div class="contact-links">
                    <a href="mailto:lucy.gardener@pm.me">lucy.gardener@pm.me <span>↗</span></a>
                    <a href="https://github.com/LilithsDemon" target="_blank" rel="noopener noreferrer">GitHub
                        <span>↗</span></a>
                </div>
            </div>
            <form class="contact-form" method="post" action="#contact">
                <?php if ($status === 'success'): ?>
                    <p class="form-status success" role="status">Thanks — your message is ready for Lucy.</p>
                <?php elseif ($status === 'error'): ?>
                    <p class="form-status error" role="alert">Please add your name, a valid email, and a message.</p>
                <?php elseif ($status === 'email_unavailable'): ?>
                    <p class="form-status error" role="alert">The form could not send mail in this environment. Please use
                        the email link instead.</p>
                <?php endif; ?>
                <label>Name
                    <input type="text" name="name" autocomplete="name" required>
                </label>
                <label>Email
                    <input type="email" name="email" autocomplete="email" required>
                </label>
                <label>Message
                    <textarea name="message" rows="5" required></textarea>
                </label>
                <div class="honeypot" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <button class="button button-primary" type="submit">Send message <span
                        aria-hidden="true">→</span></button>
            </form>
        </section>
    </main>

    <footer>
        <a class="brand" href="#top"><span class="brand-mark">LG</span><span>Lucy Gardener</span></a>
        <p>© <?= date('Y') ?> Lucy Gardener</p>
        <a href="#top" class="back-to-top">Back to top ↑</a>
    </footer>

    <script src="./js/script.js"></script>
</body>

</html>