<?php

declare(strict_types=1);

require __DIR__ . '/src/old_price.php';

/** The new version, in words that we understand */
function orderTotal(float $price, int $quantity, ?string $group = null): float
{
    $goods = $price * $quantity;
    $goods *= $quantity >= 10 ? 0.9 : 1;
    $goods *= $group === 'VIP' ? 0.95 : 1;
    $shipping = $goods > 500 || $group === 'STAFF' ? 0 : 49;
    $goods *= $group === 'STAFF' ? 0.5 : 1;

    return round($goods + $shipping);
}

$same = 0;
$different = [];
foreach ([0, 1, 49.99, 50, 100, 500, 500.01] as $price) {
    foreach ([0, 1, 9, 10, 11, 100] as $quantity) {
        foreach ([null, '', 'VIP', 'vip', 'STAFF'] as $group) {
            $old = calc($price, $quantity, $group);
            $new = orderTotal($price, $quantity, $group);
            $old === $new ? $same++ : $different[] = "$price x $quantity ($group): $old, now $new";
        }
    }
}
echo "$same cases are the same\n", implode("\n", $different) ?: 'No difference', "\n";
