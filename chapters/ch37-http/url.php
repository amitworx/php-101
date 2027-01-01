<?php

declare(strict_types=1);

$url = 'https://shop.example:8443/lamps/desk%20lamp?color=red&size=m#reviews';
$parts = parse_url($url);

foreach ($parts as $name => $value) {
    echo str_pad($name, 9), $value, "\n";
}

parse_str($parts['query'], $query);
echo 'color is ', $query['color'], ', and the path means "', rawurldecode($parts['path']), "\"\n";

echo 'https://shop.example/search?' . http_build_query(['q' => 'salt & pepper', 'page' => 2]), "\n";
