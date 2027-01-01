<?php

declare(strict_types=1);

$items = [['Notebook', 3, 45.5], ['Fountain pen', 1, 1299], ['Ink', 12, 80]];

foreach ($items as [$name, $count, $price]) {
    echo sprintf("%-14s %3d x %9.2f", $name, $count, $price), "\n";
}

echo sprintf('INV-%05d', 42), "\n";
echo sprintf('%d%% done', 80), "\n";
echo number_format(1234567.891, 2), "\n";
