<?php

declare(strict_types=1);

require __DIR__ . '/src/View.php';

echo new View(__DIR__ . '/templates')->render('products', [
    'layout' => 'layout',
    'title' => 'Products',
    'products' => [],
]);
