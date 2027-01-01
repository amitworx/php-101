<?php

declare(strict_types=1);

$news = ['The new lamp is here', 'Closed on Monday']; // would come from the database
$html = '<ul><li>' . implode('</li><li>', array_map(htmlspecialchars(...), $news)) . '</li></ul>';
$etag = '"' . hash('xxh3', $html) . '"';

header('Cache-Control: public, max-age=60, stale-while-revalidate=600');
header("ETag: $etag");
if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
    http_response_code(304);
    exit;
}
echo $html;
