<?php

declare(strict_types=1);

final class NotEnoughStock extends RuntimeException
{
    public function __construct(
        public readonly string $product,
        public readonly int $wanted,
        public readonly int $available,
    ) {
        parent::__construct("Only $available of \"$product\" left, $wanted wanted.");
    }
}

function reserve(string $product, int $wanted): void
{
    $stock = ['lamp' => 3];
    $available = $stock[$product] ?? 0;

    if ($wanted > $available) {
        throw new NotEnoughStock($product, $wanted, $available);
    }
}

try {
    reserve('lamp', 5);
} catch (NotEnoughStock $problem) {
    echo $problem->getMessage(), "\n";
    echo "Would you like {$problem->available} instead?\n";
}
