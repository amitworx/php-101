<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';
require __DIR__ . '/start.php';

$api = startApi();
$new = '{"title": "Green Door", "price": 275}';
$headers = ['Content-Type' => 'application/json', 'Idempotency-Key' => 'b3f1-first-try'];

$first = $api->send('POST', '/v1/books', $headers, $new);
$again = $api->send('POST', '/v1/books', $headers, $new);
echo "$first->status $first->body ", $first->header('Location'), "\n";
echo "$again->status $again->body a replay: ", $again->header('Idempotent-Replay'), "\n";

$other = $api->send('POST', '/v1/books', $headers, '{"title": "Blue Door", "price": 1}');
echo "$other->status $other->body\n";

$books = json_decode($api->get('/v1/books')->body, true)['data'];
echo count($books), " books\n";
