<?php

declare(strict_types=1);

function callCustomer(?string $phone): string
{
    if ($phone === null) {
        return 'No phone number, so we send a letter.';
    }

    return "Calling $phone.";
}

function findSeat(string $code): int|false
{
    return $code === 'A7' ? 7 : false;
}

echo callCustomer('555-0142'), "\n";
echo callCustomer(null), "\n";
var_dump(findSeat('A7'), findSeat('Z9'));
