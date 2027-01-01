<?php

declare(strict_types=1);

namespace Library\Domain;

use DateTimeImmutable;
use DomainException;

final class Loan
{
    private const int FEE_PER_DAY = 10;
    private const int HIGHEST_FEE = 200;

    public private(set) ?DateTimeImmutable $returnedAt = null;

    public function __construct(
        public readonly int $id,
        public readonly string $reader,
        public readonly string $book,
        public readonly DateTimeImmutable $dueAt,
    ) {}

    /** @return int the fee in rupees */
    public function return(DateTimeImmutable $today): int
    {
        if ($this->returnedAt !== null) {
            throw new DomainException("\"$this->book\" has already come back.");
        }
        $this->returnedAt = $today;
        $daysLate = $today > $this->dueAt ? $this->dueAt->diff($today)->days : 0;

        return min($daysLate * self::FEE_PER_DAY, self::HIGHEST_FEE);
    }
}
