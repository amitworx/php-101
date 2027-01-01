<?php

declare(strict_types=1);

final class MutableCart
{
    public array $items = [];
}

final readonly class Cart
{
    /** @param list<string> $items */
    public function __construct(public array $items = []) {}

    public function with(string $item): self
    {
        return new self([...$this->items, $item]);
    }
}

function previewWithGiftWrap(MutableCart $cart): int
{
    $cart->items[] = 'gift wrap';

    return count($cart->items);
}

$mutable = new MutableCart();
$mutable->items = ['lamp'];
previewWithGiftWrap($mutable);
echo 'Mutable cart: ', implode(', ', $mutable->items), "\n";

$cart = new Cart(['lamp']);
$preview = $cart->with('gift wrap');
echo 'Cart: ', implode(', ', $cart->items), "\n";
echo 'Preview: ', implode(', ', $preview->items), "\n";
