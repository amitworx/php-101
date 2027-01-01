<?php

declare(strict_types=1);

namespace Expenses\Tests;

use Expenses\{Category, CsvImporter, Expense, Ledger, Money, MonthlyReport};
use InvalidArgumentException;
use PDO;
use PHPUnit\Framework\Attributes\{DataProvider, TestWith};
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/application.php';

final class ExpensesTest extends TestCase
{
    #[TestWith(['249.50', 24950])]
    #[TestWith(['12.5', 1250])]
    #[TestWith(['1,240', 124000])]
    public function testReadsAmounts(string $text, int $paise): void
    {
        self::assertSame($paise, Money::parse($text)->paise);
    }

    #[TestWith(['-5'])]
    #[TestWith(['12O'])]
    #[TestWith(['1.234'])]
    #[TestWith([''])]
    public function testRefusesOtherAmounts(string $text): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::parse($text);
    }

    public function testThereIsNo31February(): void
    {
        $this->expectExceptionMessage('"2027-02-31" is not a date.');

        Expense::parseDate('2027-02-31');
    }

    public function testImportingTwiceAddsNothing(): void
    {
        $importer = new CsvImporter(new Ledger(new PDO('sqlite::memory:')));

        $first = $importer->import(__DIR__ . '/../bank.csv');
        $second = $importer->import(__DIR__ . '/../bank.csv');

        self::assertSame([5, 0], [$first->added, $first->alreadyKnown]);
        self::assertSame([0, 5], [$second->added, $second->alreadyKnown]);
        self::assertCount(2, $first->errors);
        self::assertStringStartsWith('Line 5:', $first->errors[0]);
    }

    public function testAMonthEndsBeforeTheNextOneBegins(): void
    {
        $ledger = new Ledger(new PDO('sqlite::memory:'));
        foreach (['2026-12-31', '2027-01-01', '2027-01-31', '2027-02-01'] as $day) {
            $ledger->add(new Expense(Expense::parseDate($day), new Money(100), Category::Fun, $day));
        }

        $notes = array_map(fn (Expense $e): string => $e->note, $ledger->ofMonth(Expense::parseDate('2027-01', 'Y-m')));

        self::assertSame(['2027-01-01', '2027-01-31'], $notes);
    }

    /** @param list<array{Category, int}> $expenses */
    #[DataProvider('reports')]
    public function testReport(array $expenses, int $total, string $order): void
    {
        $report = new MonthlyReport(array_map(
            fn (array $e): Expense => new Expense(Expense::parseDate('2027-01-01'), new Money($e[1]), $e[0], 'test'),
            $expenses,
        ));

        self::assertSame($total, $report->total->paise);
        self::assertSame($order, implode(',', array_keys($report->byCategory)));
    }

    /** @return iterable<string, array{list<array{Category, int}>, int, string}> */
    public static function reports(): iterable
    {
        yield 'nothing at all' => [[], 0, ''];
        yield 'the largest first' => [[[Category::Food, 100], [Category::Home, 500], [Category::Food, 300]], 900, 'home,food'];
    }
}
