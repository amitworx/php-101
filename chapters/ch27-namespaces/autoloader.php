<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    echo "(looking for $class)\n";
    $prefix = 'Shop\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $path = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

use Shop\Catalog\Product;

$lamp = new Product('Lamp', 799);
$desk = new Product('Desk', 4500);
echo $lamp->label(), "\n", $desk->label(), "\n";
