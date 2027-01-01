<?php

// Needs PHP 8.6
declare(strict_types=1);

$toSlug = fn (string $title): string => $title
    |> strtolower(...)
    |> preg_replace('/[^a-z ]/', '', ?)
    |> trim(...)
    |> str_replace(' ', '-', ?);

echo $toSlug('  Ten EASY Breakfasts!  '), "\n";

$withTax = round(?, 2);
echo $withTax(118.456), "\n";

echo clamp(130, 0, 100), ' ', clamp(-5, 0, 100), ' ', clamp(42, 0, 100), "\n";
