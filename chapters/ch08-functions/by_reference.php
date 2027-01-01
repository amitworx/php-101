<?php

declare(strict_types=1);

function addTaxCopy(int $price): int
{
    $price += intdiv($price * 18, 100);

    return $price;
}

function addTaxInPlace(int &$price): void
{
    $price += intdiv($price * 18, 100);
}

$price = 1000;
echo addTaxCopy($price), ', and $price is still ', $price, "\n";

addTaxInPlace($price);
echo '$price is now ', $price, "\n";
