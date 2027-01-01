<?php

declare(strict_types=1);

namespace Shop;

/** Something that the caller should hear about. */
final class Problem extends \RuntimeException
{
    public function __construct(public readonly int $status, string $detail)
    {
        parent::__construct($detail);
    }
}

final class OrderInput
{
    /** @return array<string, int> quantities by SKU */
    public static function read(string $json): array
    {
        $data = json_decode($json, true);
        $lines = is_array($data) ? $data['lines'] ?? null : null;
        if (!is_array($lines) || $lines === [] || count($lines) > 50) {
            throw new Problem(422, 'An order needs 1 to 50 lines.');
        }
        $quantities = [];
        foreach ($lines as $line) {
            $sku = $line['sku'] ?? null;
            $quantity = $line['quantity'] ?? null;
            if (!is_string($sku) || !is_int($quantity) || $quantity < 1 || $quantity > 100 || isset($quantities[$sku])) {
                throw new Problem(422, 'Each line needs its own sku and a quantity from 1 to 100.');
            }
            $quantities[$sku] = $quantity;
        }

        return $quantities;
    }
}
