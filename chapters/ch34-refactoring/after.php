<?php

declare(strict_types=1);

enum Zone
{
    case Domestic;
    case Abroad;

    public function basePrice(): int
    {
        return match ($this) { self::Domestic => 40, self::Abroad => 200 };
    }

    public function pricePerExtraStep(): int
    {
        return match ($this) { self::Domestic => 20, self::Abroad => 150 };
    }
}

final readonly class ParcelItem
{
    public function __construct(public int $grams, public int $quantity) {}

    public function totalGrams(): int { return $this->grams * $this->quantity; }
}

final readonly class Postage
{
    private const int INCLUDED_GRAMS = 500;
    private const int STEP_GRAMS = 500;
    private const int EXPRESS_FEE = 60;

    /** @param list<ParcelItem> $items */
    public function price(array $items, Zone $zone, bool $express = false): int
    {
        if ($items === []) {
            return 0;
        }

        return $zone->basePrice()
            + $this->extraSteps($items) * $zone->pricePerExtraStep()
            + ($express ? self::EXPRESS_FEE : 0);
    }

    /** @param list<ParcelItem> $items */
    private function extraSteps(array $items): int
    {
        $grams = array_sum(array_map(fn (ParcelItem $item): int => $item->totalGrams(), $items));

        return (int) ceil(max(0, $grams - self::INCLUDED_GRAMS) / self::STEP_GRAMS);
    }
}

$parcel = [new ParcelItem(420, 1), new ParcelItem(15, 10)];
$postage = new Postage();
echo $postage->price($parcel, Zone::Domestic), ' ', $postage->price($parcel, Zone::Abroad), ' ';
echo $postage->price($parcel, Zone::Domestic, express: true), ' ', $postage->price([], Zone::Domestic), "\n";
