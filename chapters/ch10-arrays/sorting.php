<?php

declare(strict_types=1);

$numbers = [40, 7, 100, 23];
sort($numbers);
echo implode(' ', $numbers), "\n";

$votes = ['tea' => 12, 'coffee' => 30, 'juice' => 21];
arsort($votes);
echo json_encode($votes), "\n";

ksort($votes);
echo json_encode($votes), "\n";

$books = [['title' => 'B', 'price' => 499], ['title' => 'A', 'price' => 350]];
usort($books, fn (array $x, array $y): int => $x['price'] <=> $y['price']);
echo $books[0]['title'], "\n";
