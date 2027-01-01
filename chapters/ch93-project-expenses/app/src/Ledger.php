<?php

declare(strict_types=1);

namespace Expenses;

use DateTimeImmutable;
use PDO;

final readonly class Ledger
{
    public function __construct(private PDO $pdo)
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS expenses (
            id INTEGER PRIMARY KEY, date TEXT NOT NULL, paise INTEGER NOT NULL CHECK (paise > 0),
            category TEXT NOT NULL, note TEXT NOT NULL, reference TEXT UNIQUE)');
    }

    /** Returns false when an expense with this reference is already there. */
    public function add(Expense $expense, ?string $reference = null): bool
    {
        $insert = $this->pdo->prepare('INSERT INTO expenses (date, paise, category, note, reference)
            VALUES (?, ?, ?, ?, ?) ON CONFLICT (reference) DO NOTHING');
        $insert->execute([$expense->date->format('Y-m-d'), $expense->amount->paise, $expense->category->value, $expense->note, $reference]);

        return $insert->rowCount() === 1;
    }

    /** @return list<Expense> */
    public function ofMonth(DateTimeImmutable $month): array
    {
        $query = $this->pdo->prepare('SELECT date, paise, category, note FROM expenses WHERE date >= ? AND date < ? ORDER BY date, id');
        $query->execute([$month->format('Y-m-01'), $month->modify('first day of next month')->format('Y-m-d')]);

        return array_map(fn (array $row): Expense => new Expense(
            new DateTimeImmutable($row['date']),
            new Money((int) $row['paise']),
            Category::from($row['category']),
            $row['note'],
        ), $query->fetchAll(PDO::FETCH_ASSOC));
    }
}
