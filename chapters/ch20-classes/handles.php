<?php

declare(strict_types=1);

final class Basket
{
    /** @var list<string> */
    public array $items = [];
}

function addGift(Basket $basket): void
{
    $basket->items[] = 'free sticker';
}

$basket = new Basket();
$same = $basket;
$copy = clone $basket;

addGift($basket);

echo count($basket->items), count($same->items), count($copy->items), "\n";
var_dump($basket === $same, $basket === $copy);
