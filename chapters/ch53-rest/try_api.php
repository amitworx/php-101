<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';
require __DIR__ . '/start.php';

$api = startApi();
echo $api->get('/v1/books/2'), "\n\n";
echo $api->get('/v1/books/99'), "\n\n";
echo $api->send('PATCH', '/v1/books/2', body: '{"price": 350}'), "\n\n";
echo $api->send('PUT', '/v1/books/2', body: '{}'), "\n\n";
echo $api->send('DELETE', '/v1/books/2')->status, ', then ', $api->send('DELETE', '/v1/books/2')->status, "\n";
