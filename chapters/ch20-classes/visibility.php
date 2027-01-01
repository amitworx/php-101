<?php

declare(strict_types=1);

class Account
{
    private int $balance = 0;

    public function deposit(int $amount): void
    {
        $this->mustBePositive($amount);
        $this->balance += $amount;
    }

    public function balance(): int
    {
        return $this->balance;
    }

    private function mustBePositive(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('The amount must be more than zero.');
        }
    }
}

$account = new Account();
$account->deposit(500);
echo $account->balance(), "\n";

$account->balance = 1_000_000;
