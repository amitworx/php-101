<?php

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
header('Content-Type: text/plain');

if ($path === '/health') {
    $ready = is_writable('/app/var');
    http_response_code($ready ? 200 : 503);
    echo $ready ? "ok\n" : "var is not writable\n";
    exit;
}
if ($path !== '/') {
    http_response_code(404);
    echo "Not found\n";
    exit;
}
echo 'Hello from PHP ', PHP_MAJOR_VERSION, '.', PHP_MINOR_VERSION, ', release ', getenv('RELEASE') ?: 'unknown', "\n";
