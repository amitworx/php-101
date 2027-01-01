<?php

declare(strict_types=1);

require __DIR__ . '/src/Metrics.php';

$metrics = new Metrics();
foreach ([['/products', 200, 0.08], ['/products', 200, 0.3], ['/checkout', 500, 2.4]] as [$route, $status, $seconds]) {
    $metrics->count('http_requests_total', ['route' => $route, 'status' => (string) $status]);
    $metrics->duration('http_request_duration_seconds', $seconds);
}
echo $metrics->page();
