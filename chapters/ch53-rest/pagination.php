<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';
require __DIR__ . '/start.php';

$api = startApi();
$next = '/v1/books?limit=2';
while ($next !== null) {
    $answer = $api->get($next);
    echo implode(', ', array_column(json_decode($answer->body, true)['data'], 'title')), "\n";
    $next = preg_match('~<([^>]+)>; rel="next"~', $answer->header('Link'), $m) === 1 ? $m[1] : null;
}
