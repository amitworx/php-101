<?php

declare(strict_types=1);

function files(array $folder, string $path = ''): Generator
{
    foreach ($folder as $name => $content) {
        if (is_array($content)) {
            yield from files($content, "$path$name/");
        } else {
            yield "$path$name" => $content;
        }
    }
}

$disk = [
    'readme.txt' => 120,
    'photos' => ['cat.jpg' => 90_000, 'trips' => ['goa.jpg' => 250_000]],
];

foreach (files($disk) as $file => $size) {
    echo str_pad($file, 22), number_format($size), "\n";
}
