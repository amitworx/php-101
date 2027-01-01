<?php

declare(strict_types=1);

function orderBy(string $wish): string
{
    return match ($wish) {
        'price' => 'price ASC',
        '-price' => 'price DESC',
        default => 'name ASC',
    };
}

echo 'SELECT name FROM products ORDER BY ', orderBy('-price'), "\n";
echo 'SELECT name FROM products ORDER BY ', orderBy('price; DROP TABLE products'), "\n";
