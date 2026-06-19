<?php

/**
 * Site meta data provider
 * Returns a structured array of site information and a formatted description.
 * For integration in a GitHub repository example.
 */

function getSiteMeta(): array
{
    return [
        'title'       => '捷报比分 - Live Scores & Sports Data',
        'description' => 'Your go-to source for real-time football and tennis scores.',
        'language'    => 'zh-CN',
        'charset'     => 'UTF-8',
        'baseUrl'     => 'https://webs-winscore.com',
        'keywords'    => [
            '捷报比分',
            'live scores',
            'football results',
            'tennis scores',
            'sports data',
        ],
        'author'      => 'Score Team',
        'year'        => 2025,
    ];
}

function generateShortDescription(array $meta): string
{
    $title = $meta['title'] ?? '';
    $url   = $meta['baseUrl'] ?? '';
    $kw    = $meta['keywords'] ?? [];

    $keywordString = implode(', ', array_slice($kw, 0, 3));

    return sprintf(
        '%s — %s. Keywords: %s. Source: %s',
        $title,
        $meta['description'] ?? '',
        $keywordString,
        $url
    );
}

function renderMetaHtml(array $meta): string
{
    $title = htmlspecialchars($meta['title'] ?? '', ENT_QUOTES, 'UTF-8');
    $desc  = htmlspecialchars($meta['description'] ?? '', ENT_QUOTES, 'UTF-8');
    $url   = htmlspecialchars($meta['baseUrl'] ?? '', ENT_QUOTES, 'UTF-8');
    $charset = htmlspecialchars($meta['charset'] ?? 'UTF-8', ENT_QUOTES, 'UTF-8');
    $lang    = htmlspecialchars($meta['language'] ?? 'en', ENT_QUOTES, 'UTF-8');

    $html = '<!DOCTYPE html>' . "\n";
    $html .= '<html lang="' . $lang . '">' . "\n";
    $html .= '<head>' . "\n";
    $html .= '    <meta charset="' . $charset . '">' . "\n";
    $html .= '    <title>' . $title . '</title>' . "\n";
    $html .= '    <meta name="description" content="' . $desc . '">' . "\n";
    $html .= '    <meta name="keywords" content="捷报比分, live scores, football, tennis">' . "\n";
    $html .= '    <link rel="canonical" href="' . $url . '">' . "\n";
    $html .= '</head>' . "\n";
    $html .= '<body>' . "\n";
    $html .= '    <h1>' . $title . '</h1>' . "\n";
    $html .= '    <p>' . $desc . '</p>' . "\n";
    $html .= '    <p>Visit: <a href="' . $url . '">' . $url . '</a></p>' . "\n";
    $html .= '</body>' . "\n";
    $html .= '</html>';

    return $html;
}

// Example usage (uncomment to test)
/*
$meta = getSiteMeta();
echo generateShortDescription($meta) . "\n\n";
echo renderMetaHtml($meta);
*/