<?php

declare(strict_types=1);

$path = '/var/www/photos/beach.day.jpg';

echo basename($path), "\n";
echo dirname($path), "\n";
echo pathinfo($path, PATHINFO_EXTENSION), "\n";
echo pathinfo($path, PATHINFO_FILENAME), "\n";

var_dump(realpath(__DIR__ . '/../ch13-files') === realpath(__DIR__));
var_dump(realpath(__DIR__ . '/nowhere'));
