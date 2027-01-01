<?php

declare(strict_types=1);

namespace Shop\Orders;

use DateTimeImmutable;
use InvalidArgumentException as BadValue;
use function strtoupper as shout;
use const PHP_EOL as NEW_LINE;

final readonly class Order
{
    public function __construct(
        public string $number,
        public DateTimeImmutable $placedAt,
    ) {
        if ($number === '') {
            throw new BadValue('An order needs a number.');
        }
    }
}

$order = new Order('a-17', new DateTimeImmutable('2027-01-15'));
echo shout($order->number), ' ', $order->placedAt->format('j M Y'), NEW_LINE;
echo Order::class, NEW_LINE;
