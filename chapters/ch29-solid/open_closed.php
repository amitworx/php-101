<?php

declare(strict_types=1);

interface Discount
{
    public function apply(int $total): int;
}

final readonly class PercentOff implements Discount
{
    public function __construct(private int $percent) {}

    public function apply(int $total): int
    {
        return (int) round($total * (100 - $this->percent) / 100);
    }
}

final readonly class AmountOff implements Discount
{
    public function __construct(private int $amount, private int $from) {}

    public function apply(int $total): int
    {
        return $total >= $this->from ? $total - $this->amount : $total;
    }
}

function finalPrice(int $total, Discount ...$discounts): int
{
    return array_reduce($discounts, fn (int $sum, Discount $d): int => $d->apply($sum), $total);
}

echo finalPrice(1099, new PercentOff(10)), "\n";
echo finalPrice(1099, new PercentOff(10), new AmountOff(100, from: 500)), "\n";
