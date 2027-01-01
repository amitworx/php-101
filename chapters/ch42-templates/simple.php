<?php

declare(strict_types=1);

require __DIR__ . '/src/View.php';

$view = new View(__DIR__ . '/templates');
echo $view->render('products', ['products' => [
    ['name' => 'Lamp "Luna"', 'price' => 799],
    ['name' => 'Salt & pepper set', 'price' => 1250],
]]);
