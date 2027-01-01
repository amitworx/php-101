<?php

declare(strict_types=1);

interface Discount
{
    /** Returns the new total: never more than before, and never below zero. */
    public function apply(int $total): int;
}

final readonly class AmountOff implements Discount
{
    public function __construct(private int $amount) {}

    public function apply(int $total): int { return $total - $this->amount; }
}

final readonly class SafeAmountOff implements Discount
{
    public function __construct(private int $amount) {}

    public function apply(int $total): int { return max(0, $total - $this->amount); }
}

function keepsItsPromise(Discount $discount): bool
{
    return array_all([0, 1, 99, 5000], function (int $total) use ($discount): bool {
        $new = $discount->apply($total);

        return $new >= 0 && $new <= $total;
    });
}

var_dump(keepsItsPromise(new AmountOff(100)), keepsItsPromise(new SafeAmountOff(100)));
