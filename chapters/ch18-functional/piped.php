<?php

// Needs PHP 8.5
declare(strict_types=1);

$orders = [
    ['city' => 'Pune', 'amount' => 500],
    ['city' => 'Goa', 'amount' => 900],
    ['city' => 'Pune', 'amount' => 250],
];

$total = $orders
    |> (fn (array $o): array => array_filter($o, fn (array $x): bool => $x['city'] === 'Pune'))
    |> (fn (array $o): array => array_column($o, 'amount'))
    |> array_sum(...);

echo "Pune: $total\n";
