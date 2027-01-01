<?php

// Needs PHP 8.5
declare(strict_types=1);

$title = '  Ten EASY Breakfasts!  ';

$nested = str_replace(' ', '-', trim(preg_replace('/[^a-z ]/', '', strtolower($title))));

$piped = $title
    |> strtolower(...)
    |> (fn (string $s): string => preg_replace('/[^a-z ]/', '', $s))
    |> trim(...)
    |> (fn (string $s): string => str_replace(' ', '-', $s));

echo $nested, "\n", $piped, "\n";
echo array_last([3, 5, 8]), ' ', array_first([3, 5, 8]), "\n";
