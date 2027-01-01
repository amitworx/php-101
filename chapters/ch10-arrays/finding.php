<?php

declare(strict_types=1);

$stock = ['pens' => 0, 'paper' => 14, 'glue' => 3];

echo array_find_key($stock, fn (int $n): bool => $n > 5), "\n";
var_dump(array_any($stock, fn (int $n): bool => $n === 0));
var_dump(array_all($stock, fn (int $n): bool => $n > 0));
