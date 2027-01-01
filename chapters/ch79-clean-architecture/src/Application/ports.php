<?php

declare(strict_types=1);

namespace Library\Application;

use Library\Domain\Loan;

interface Loans
{
    public function find(int $id): ?Loan;

    public function save(Loan $loan): void;
}

interface Messages
{
    public function tell(string $reader, string $text): void;
}
