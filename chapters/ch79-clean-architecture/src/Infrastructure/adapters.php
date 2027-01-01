<?php

declare(strict_types=1);

namespace Library\Infrastructure;

use DateTimeImmutable;
use Library\Application\Loans;
use Library\Application\Messages;
use Library\Domain\Loan;
use PDO;

final readonly class SqlLoans implements Loans
{
    public function __construct(private PDO $pdo) {}

    public function find(int $id): ?Loan
    {
        $query = $this->pdo->prepare('SELECT id, reader, book, due_at FROM loans WHERE id = ? AND returned_at IS NULL');
        $query->execute([$id]);
        $row = $query->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : new Loan((int) $row['id'], $row['reader'], $row['book'], new DateTimeImmutable($row['due_at']));
    }

    public function save(Loan $loan): void
    {
        $this->pdo->prepare('UPDATE loans SET returned_at = ? WHERE id = ?')
            ->execute([$loan->returnedAt?->format('Y-m-d'), $loan->id]);
    }
}

final class ScreenMessages implements Messages
{
    public function tell(string $reader, string $text): void
    {
        echo "  [to $reader] $text\n";
    }
}
