<?php

// Needs PHP 8.5
declare(strict_types=1);

$title = '  Ten Easy Breakfasts ';

$address = $title
    |> trim(...)
    |> strtolower(...)
    |> (fn ($text) => str_replace(' ', '-', $text));

echo $address, "\n";
