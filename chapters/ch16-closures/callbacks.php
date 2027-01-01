<?php

declare(strict_types=1);

/**
 * @param list<array{name: string, price: int}> $products
 * @param callable(array{name: string, price: int}): bool $rule
 */
function listProducts(array $products, callable $rule): void
{
    foreach ($products as $product) {
        if ($rule($product)) {
            echo '- ', $product['name'], "\n";
        }
    }
}

$products = [
    ['name' => 'Lamp', 'price' => 799],
    ['name' => 'Desk', 'price' => 4500],
    ['name' => 'Pen', 'price' => 30],
];

echo "Cheap:\n";
listProducts($products, fn (array $p): bool => $p['price'] < 1000);

echo "Short names:\n";
listProducts($products, fn (array $p): bool => strlen($p['name']) === 3);
