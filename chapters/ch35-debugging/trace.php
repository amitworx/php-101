<?php

declare(strict_types=1);

final class PriceList
{
    public function priceOf(string $product): int
    {
        return ['lamp' => 799][$product]
            ?? throw new OutOfBoundsException("No price for \"$product\".");
    }
}

final readonly class Checkout
{
    public function __construct(private PriceList $prices) {}

    /** @param list<string> $products */
    public function total(array $products): int
    {
        return array_sum(array_map(fn (string $p): int => $this->prices->priceOf($p), $products));
    }
}

try {
    new Checkout(new PriceList())->total(['lamp', 'Lamp']);
} catch (OutOfBoundsException $problem) {
    echo $problem->getMessage(), "\n\n", $problem->getTraceAsString(), "\n";
}
