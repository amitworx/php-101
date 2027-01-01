<?php

declare(strict_types=1);

use Library\Application\{Loans, Messages, ReturnBook};
use Library\Domain\Loan;

foreach (['Domain/Loan', 'Application/ports', 'Application/ReturnBook'] as $file) {
    require __DIR__ . "/../src/$file.php";
}

// 1. a) Domain  b) Presentation  c) Infrastructure  d) Application  e) Infrastructure

// 2. The rule belongs to the loan. The use case would only find, extend and save.
final class ExtendableLoan
{
    private bool $extended = false;

    public function __construct(public private(set) DateTimeImmutable $dueAt) {}

    public function extend(DateTimeImmutable $today): void
    {
        if ($this->extended) {
            throw new DomainException('You can extend a loan only once.');
        }
        if ($today > $this->dueAt) {
            throw new DomainException('This book is already late.');
        }
        $this->dueAt = $this->dueAt->modify('+2 weeks');
        $this->extended = true;
    }
}
$day = fn (string $date): DateTimeImmutable => new DateTimeImmutable($date);
$loan = new ExtendableLoan($day('2027-01-10'));
$loan->extend($day('2027-01-09'));
assert($loan->dueAt == $day('2027-01-24'));
foreach ([[$loan, '2027-01-11'], [new ExtendableLoan($day('2027-01-10')), '2027-01-11']] as [$refused, $date]) {
    try {
        $refused->extend($day($date));
        assert(false);
    } catch (DomainException) {
    }
}

// 3. No database, no mail, and it takes no time at all.
final class LoansInMemory implements Loans
{
    /** @param array<int, Loan> $loans */
    public function __construct(private array $loans) {}

    public function find(int $id): ?Loan
    {
        return $this->loans[$id] ?? null;
    }

    public function save(Loan $loan): void
    {
        $this->loans[$loan->id] = $loan;
    }
}
$messages = new class implements Messages {
    /** @var list<string> */
    public array $sent = [];

    public function tell(string $reader, string $text): void
    {
        $this->sent[] = "$reader: $text";
    }
};
$loans = new LoansInMemory([1 => new Loan(1, 'Asha', 'Birds', $day('2027-01-10')), 2 => new Loan(2, 'Ben', 'Bread', $day('2026-01-10'))]);
$return = new ReturnBook($loans, $messages);
assert($return(1, $day('2027-01-10')) === 0 && $messages->sent === []);
assert($return(2, $day('2027-01-10')) === 200 && count($messages->sent) === 1);

echo "All checks passed.\n";
