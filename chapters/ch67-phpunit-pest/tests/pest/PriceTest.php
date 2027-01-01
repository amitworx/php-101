<?php

declare(strict_types=1);

function total(int $price, int $quantity): int
{
    return $quantity >= 10 ? intdiv($price * $quantity * 90, 100) : $price * $quantity;
}

it('multiplies the price', function (): void {
    expect(total(250, 2))->toBe(500);
});

it('gives a discount', function (int $quantity, int $expected): void {
    expect(total(100, $quantity))->toBe($expected);
})->with([
    'just below' => [9, 900],
    'exactly ten' => [10, 900],
    'twenty' => [20, 1800],
]);
