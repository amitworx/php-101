<?php

declare(strict_types=1);

final class Wallet
{
    public function __construct(private int $paise) {}

    public function pay(int $price): bool
    {
        if ($price > $this->paise) {
            return false;
        }
        $this->paise -= $price;

        return true;
    }
}

$wallet = new Wallet(5000);

// Asking would be: if ($wallet->getPaise() >= 3000) { $wallet->setPaise(...); }
// Telling is:
echo $wallet->pay(3000) ? "Paid.\n" : "Not enough money.\n";
echo $wallet->pay(3000) ? "Paid.\n" : "Not enough money.\n";
