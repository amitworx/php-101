<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');

foreach (['/product.php?id=1', '/product.php?id=99', '/product.php?id=lamp'] as $path) {
    $answer = $site->get($path);
    echo "$path\n  $answer->status: ", trim($answer->body), "\n";
}
