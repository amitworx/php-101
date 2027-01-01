<?php

declare(strict_types=1);

final class PriceList
{
    /** @var array<string, int> */
    public array $prices;

    public function __construct(string $file)
    {
        echo "(reading $file...)\n";
        $this->prices = ['lamp' => 799, 'desk' => 4500];
    }
}

$reflector = new ReflectionClass(PriceList::class);
$prices = $reflector->newLazyGhost(function (PriceList $list): void {
    $list->__construct('prices.csv');
});

echo "We have a price list.\n";
echo 'A lamp costs ', $prices->prices['lamp'], "\n";
echo 'A desk costs ', $prices->prices['desk'], "\n";
