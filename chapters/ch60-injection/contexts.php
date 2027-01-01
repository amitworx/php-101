<?php

declare(strict_types=1);

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function js(mixed $value): string
{
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
}

function safeLink(string $url): string
{
    $scheme = strtolower((string) parse_url(trim($url), PHP_URL_SCHEME));

    return in_array($scheme, ['http', 'https'], true) ? $url : '#';
}

$name = 'O\'Brien & </script><script>alert(1)</script>';

echo '1. ', '<p title="' . e($name) . '">', "\n";
echo '2. ', '<script>const name = ' . js($name) . ';</script>', "\n";
echo '3. ', '<a href="/search?' . e(http_build_query(['q' => $name])) . '">', "\n";
echo '4. ', '<a href="' . e(safeLink('javascript:alert(1)')) . '">', "\n";
echo '5. ', '<a href="' . e(safeLink('https://example.com/?a=1&b=2')) . '">', "\n";
