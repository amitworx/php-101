<?php

declare(strict_types=1);

final class PriceInRange
{
    public function __construct(
        private int $from,
        private int $to,
    ) {}

    public function __invoke(int $price): bool
    {
        return $price >= $this->from && $price <= $this->to;
    }
}

$affordable = new PriceInRange(100, 1000);

var_dump($affordable(250));
echo implode(', ', array_filter([50, 250, 999, 4500], $affordable)), "\n";
var_dump(is_callable($affordable), is_callable('no_such_function'));
