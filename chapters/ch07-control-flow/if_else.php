<?php

declare(strict_types=1);

$age = 11;

if ($age < 5) {
    $price = 0;
} elseif ($age < 18) {
    $price = 50;
} else {
    $price = 120;
}

echo "A ticket costs $price.\n";
