<?php

function getVisibleProjects(): array
{
    $result = ExecuteCommandNoParams(
        "SELECT * FROM `Projects` WHERE `Display` = 1 ORDER BY `ProjectName`"
    );

    if ($result === false) {
        DieWithStatus('Unable to load projects', 500);
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getProjectSlug(string $projectName): string
{
    $slug = strtolower(trim($projectName));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim((string) $slug, '-');

    return $slug !== '' ? $slug : 'project';
}

function projectBlogEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getProjectSlugs(array $projects): array
{
    $counts = [];
    $slugs = [];

    foreach ($projects as $project) {
        $baseSlug = getProjectSlug((string) $project['ProjectName']);
        $counts[$baseSlug] = ($counts[$baseSlug] ?? 0) + 1;
        $slugs[] = $counts[$baseSlug] === 1
            ? $baseSlug
            : $baseSlug . '-' . $counts[$baseSlug];
    }

    return $slugs;
}

function renderProjectMarkdown(string $markdown): string
{
    $lines = preg_split('/\r\n|\r|\n/', trim($markdown));
    if ($lines === false) {
        return '';
    }

    $html = [];
    $paragraph = [];
    $listType = null;

    $closeBlocks = static function () use (&$html, &$paragraph, &$listType): void {
        if ($paragraph !== []) {
            $html[] = '<p>' . renderProjectMarkdownInline(implode(' ', $paragraph)) . '</p>';
            $paragraph = [];
        }

        if ($listType !== null) {
            $html[] = '</' . $listType . '>';
            $listType = null;
        }
    };

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            $closeBlocks();
            continue;
        }

        if (preg_match('/^(#{1,3})\s+(.+)$/', $line, $match) === 1) {
            $closeBlocks();
            $level = min(strlen($match[1]) + 1, 4);
            $html[] = '<h' . $level . '>' . renderProjectMarkdownInline($match[2]) . '</h' . $level . '>';
            continue;
        }

        if (preg_match('/^[-*]\s+(.+)$/', $line, $match) === 1) {
            if ($paragraph !== []) {
                $closeBlocks();
            }
            if ($listType !== 'ul') {
                $closeBlocks();
                $html[] = '<ul>';
                $listType = 'ul';
            }
            $html[] = '<li>' . renderProjectMarkdownInline($match[1]) . '</li>';
            continue;
        }

        if (preg_match('/^\d+\.\s+(.+)$/', $line, $match) === 1) {
            if ($paragraph !== []) {
                $closeBlocks();
            }
            if ($listType !== 'ol') {
                $closeBlocks();
                $html[] = '<ol>';
                $listType = 'ol';
            }
            $html[] = '<li>' . renderProjectMarkdownInline($match[1]) . '</li>';
            continue;
        }

        if ($listType !== null) {
            $closeBlocks();
        }
        $paragraph[] = $line;
    }

    $closeBlocks();

    return implode("\n", $html);
}

function renderProjectMarkdownInline(string $text): string
{
    $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $text = preg_replace_callback(
        '/\[([^\]]+)\]\((https?:\/\/[^\s)]+|mailto:[^\s)]+)\)/',
        static function (array $match): string {
            $label = $match[1];
            $url = $match[2];
            $external = strpos($url, 'https://') === 0 || strpos($url, 'http://') === 0;
            $attributes = $external ? ' target="_blank" rel="noopener noreferrer"' : '';

            return '<a href="' . $url . '"' . $attributes . '>' . $label . '</a>';
        },
        $text
    );
    $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);
    $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text);
    $text = preg_replace('/(?<!\*)\*([^*]+)\*(?!\*)/', '<em>$1</em>', $text);

    return $text;
}
