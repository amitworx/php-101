<?php

declare(strict_types=1);

require __DIR__ . '/../app/src/application.php';

use Expenses\{Category, Expense, Money, MonthlyReport};

// 1. Show the ID in a list command, and delete by ID. Ask with $io->confirm(), and offer --force for scripts.

// 2. Budgets in paise, for each category.
/**
 * @param array<string, int> $budgets
 * @return list<string>
 */
function overBudget(MonthlyReport $report, array $budgets): array
{
    $warnings = [];
    foreach ($report->byCategory as $category => $spent) {
        $over = $spent->paise - ($budgets[$category] ?? PHP_INT_MAX);
        if ($over > 0) {
            $warnings[] = "$category: " . new Money($over) . ' over the budget';
        }
    }

    return $warnings;
}
$expense = fn (Category $category, int $paise): Expense => new Expense(Expense::parseDate('2027-01-01'), new Money($paise), $category, 'test');
$january = new MonthlyReport([$expense(Category::Food, 60000), $expense(Category::Fun, 1000)]);
assert(overBudget($january, ['food' => 50000, 'fun' => 1000]) === ['food: 100.00 over the budget']);

// 3. A spreadsheet would run it as a formula. Put an apostrophe in front of it.
function safeCell(string $text): string
{
    return preg_match('/^[=+\-@\t\r]/', $text) === 1 ? "'$text" : $text;
}
assert(safeCell('=1+1') === "'=1+1" && safeCell('Lunch') === 'Lunch');

// 4. All categories that occur in one of the two.
/** @return array<string, int> the difference in paise */
function compareMonths(MonthlyReport $now, MonthlyReport $before): array
{
    $changes = [];
    foreach (array_keys($now->byCategory + $before->byCategory) as $category) {
        $changes[$category] = ($now->byCategory[$category]->paise ?? 0) - ($before->byCategory[$category]->paise ?? 0);
    }

    return $changes;
}
$december = new MonthlyReport([$expense(Category::Food, 40000), $expense(Category::Home, 500)]);
assert(compareMonths($january, $december) === ['food' => 20000, 'fun' => 1000, 'home' => -500]);

echo "All checks passed.\n";
