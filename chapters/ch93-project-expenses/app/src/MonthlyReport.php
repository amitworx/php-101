<?php

declare(strict_types=1);

namespace Expenses;

final readonly class MonthlyReport
{
    /** @var array<string, Money> the largest first */
    public array $byCategory;
    public Money $total;

    /** @param list<Expense> $expenses */
    public function __construct(array $expenses)
    {
        $sums = [];
        $total = new Money(0);
        foreach ($expenses as $expense) {
            $name = $expense->category->value;
            $sums[$name] = ($sums[$name] ?? new Money(0))->plus($expense->amount);
            $total = $total->plus($expense->amount);
        }
        uasort($sums, fn (Money $a, Money $b): int => $b->paise <=> $a->paise);
        $this->byCategory = $sums;
        $this->total = $total;
    }

    public function percent(string $category): int
    {
        return $this->total->paise === 0 ? 0 : (int) round($this->byCategory[$category]->paise / $this->total->paise * 100);
    }
}
