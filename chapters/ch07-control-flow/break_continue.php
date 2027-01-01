<?php

declare(strict_types=1);

$stock = ['apples' => 12, 'bananas' => 0, 'mangoes' => 7, 'grapes' => 30];

foreach ($stock as $fruit => $amount) {
    if ($amount === 0) {
        continue;
    }

    echo "We have $fruit.\n";

    if ($fruit === 'mangoes') {
        echo "Mangoes! I'll stop looking.\n";
        break;
    }
}
