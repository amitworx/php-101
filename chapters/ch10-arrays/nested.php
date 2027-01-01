<?php

declare(strict_types=1);

$books = [
    ['title' => 'River Songs', 'price' => 350, 'tags' => ['poetry', 'nature']],
    ['title' => 'Night Train', 'price' => 499, 'tags' => ['crime']],
    ['title' => 'Salt and Smoke', 'price' => 899, 'tags' => ['cooking', 'travel']],
];

echo $books[1]['title'], "\n";
echo $books[2]['tags'][0], "\n";

foreach ($books as $book) {
    echo "{$book['title']} ({$book['price']})\n";
}

print_r(array_column($books, 'price', 'title'));
