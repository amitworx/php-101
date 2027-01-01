<?php

declare(strict_types=1);

$body = "Lamp: 799\nDesk: 4500\n";
$tag = '"' . hash('xxh3', $body) . '"';

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-cache');
header("ETag: $tag");

if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $tag) {
    http_response_code(304);
    exit;
}

echo $body;
