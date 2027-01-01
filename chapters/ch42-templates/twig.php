<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$twig = new Environment(new FilesystemLoader(__DIR__ . '/templates'), [
    'strict_variables' => true,
    'cache' => false, // on a live site: a folder
]);

echo $twig->render('products.html.twig', ['products' => [
    ['name' => 'Lamp "Luna"', 'price' => 1799],
    ['name' => '<script>alert(1)</script>', 'price' => 1],
]]);
