<?php

declare(strict_types=1);

require __DIR__ . '/../src/PhotoStore.php';

// Here you'd check whether this visitor may see this photo.
$name = is_string($_GET['name'] ?? null) ? $_GET['name'] : '';
$path = new PhotoStore(__DIR__ . '/../out_photos')->find($name);

if ($path === null) {
    http_response_code(404);
    exit('No such photo.');
}

header('Content-Type: ' . (str_ends_with($path, '.png') ? 'image/png' : 'image/jpeg'));
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=86400');
readfile($path);
