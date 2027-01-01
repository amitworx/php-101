<?php

declare(strict_types=1);

/**
 * @param list<array{name: string, price: int, rating: float}> $products
 * @param Closure(array, array): int $order
 * @return list<string>
 */
function shopWindow(array $products, Closure $order): array
{
    usort($products, $order);

    return array_column($products, 'name');
}

$cheapestFirst = fn (array $a, array $b): int => $a['price'] <=> $b['price'];
$bestFirst = fn (array $a, array $b): int => $b['rating'] <=> $a['rating'];

$products = [
    ['name' => 'Lamp', 'price' => 799, 'rating' => 4.1],
    ['name' => 'Mug', 'price' => 250, 'rating' => 4.0],
    ['name' => 'Desk', 'price' => 4500, 'rating' => 4.8],
];

echo implode(', ', shopWindow($products, $cheapestFirst)), "\n";
echo implode(', ', shopWindow($products, $bestFirst)), "\n";
