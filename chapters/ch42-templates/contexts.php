<?php

declare(strict_types=1);

require __DIR__ . '/src/View.php';

$name = '"><script>alert(1)</script>';
$search = 'salt & pepper';
$data = ['name' => '</script><b>'];
$link = 'javascript:alert(1)';

$safeLink = fn (string $url): string => preg_match('~^(https?://|/(?!/))~i', $url) === 1 ? $url : '#';

echo '<p>', e($name), "</p>\n";
echo '<input value="', e($name), "\">\n";
echo '<a href="/search?', e(http_build_query(['q' => $search, 'page' => 2])), "\">Next</a>\n";
echo '<script>const data = ', json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR), ";</script>\n";
echo '<a href="', e($safeLink($link)), "\">Website</a>\n";
