<?php

declare(strict_types=1);

$guests = ['Meera', 'John', 'Farah'];

foreach ($guests as $guest) {
    echo "Dear $guest, you're invited!\n";
}

$stock = ['apples' => 12, 'bananas' => 0, 'mangoes' => 7];

foreach ($stock as $fruit => $amount) {
    echo "$fruit: $amount\n";
}
