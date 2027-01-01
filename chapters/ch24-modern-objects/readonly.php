<?php

declare(strict_types=1);

final class Invoice
{
    public function __construct(
        public readonly string $number,
        public readonly int $total,
    ) {}
}

$invoice = new Invoice('INV-007', 4500);
echo $invoice->number, "\n";

try {
    $invoice->total = 1;
} catch (Error $problem) {
    echo $problem->getMessage(), "\n";
}
