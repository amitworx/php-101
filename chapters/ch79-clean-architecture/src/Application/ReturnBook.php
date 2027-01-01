<?php

declare(strict_types=1);

namespace Library\Application;

use DateTimeImmutable;
use DomainException;

final readonly class ReturnBook
{
    public function __construct(private Loans $loans, private Messages $messages) {}

    public function __invoke(int $loanId, DateTimeImmutable $today): int
    {
        $loan = $this->loans->find($loanId) ?? throw new DomainException("There is no loan $loanId.");
        $fee = $loan->return($today);
        $this->loans->save($loan);
        if ($fee > 0) {
            $this->messages->tell($loan->reader, "Thanks for \"$loan->book\". The late fee is $fee rupees.");
        }

        return $fee;
    }
}
