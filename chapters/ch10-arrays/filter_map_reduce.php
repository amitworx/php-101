<?php

declare(strict_types=1);

$orders = [
    ['id' => 1, 'amount' => 500, 'paid' => true],
    ['id' => 2, 'amount' => 900, 'paid' => false],
    ['id' => 3, 'amount' => 250, 'paid' => true],
];

$paid = array_filter($orders, fn (array $o): bool => $o['paid']);
$amounts = array_map(fn (array $o): int => $o['amount'], $paid);
$total = array_reduce($amounts, fn (int $sum, int $a): int => $sum + $a, 0);

echo "Total: $total\n";
echo 'Keys after filtering: ', implode(', ', array_keys($paid)), "\n";
