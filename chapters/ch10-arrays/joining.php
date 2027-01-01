<?php

declare(strict_types=1);

$defaults = ['colour' => 'blue', 'size' => 'M', 'gift' => false];
$chosen = ['size' => 'L', 'gift' => true];

print_r([...$defaults, ...$chosen]);

$letters = ['a', 'b', 'c', 'd', 'e'];
echo implode(array_slice($letters, 1, 3)), "\n";
echo json_encode(array_chunk($letters, 2)), "\n";
echo json_encode(array_unique([3, 1, 3, 2, 1])), "\n";
