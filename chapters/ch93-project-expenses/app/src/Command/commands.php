<?php

declare(strict_types=1);

namespace Expenses\Command;

use Expenses\{Category, CsvImporter, Expense, Ledger, Money, MonthlyReport};
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\Console\Attribute\{Argument, AsCommand, Option};
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('add', 'Writes down one expense')]
final readonly class AddCommand
{
    public function __construct(private Ledger $ledger) {}

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('The amount, such as 249.50')] string $amount,
        #[Argument('food, home, transport, fun or other')] string $category,
        #[Argument('What was it for?')] string $note,
        #[Option('The day, such as 2027-01-12. Today, if you leave it out')] ?string $on = null,
    ): int {
        try {
            $expense = new Expense(Expense::parseDate($on ?? date('Y-m-d')), Money::parse($amount), Category::parse($category), $note);
        } catch (InvalidArgumentException $problem) {
            $io->error($problem->getMessage());

            return Command::INVALID;
        }
        $this->ledger->add($expense);
        $io->writeln("Noted: $expense->amount for $expense->note");

        return Command::SUCCESS;
    }
}

#[AsCommand('import', 'Reads the CSV file from the bank')]
final readonly class ImportCommand
{
    public function __construct(private CsvImporter $importer) {}

    public function __invoke(SymfonyStyle $io, #[Argument('The CSV file')] string $file): int
    {
        try {
            $result = $this->importer->import($file);
        } catch (RuntimeException $problem) {
            $io->error($problem->getMessage());

            return Command::FAILURE;
        }
        $io->writeln("$result->added added, $result->alreadyKnown already known");
        foreach ($result->errors as $error) {
            $io->writeln("  <comment>$error</comment>");
        }

        return $result->errors === [] ? Command::SUCCESS : Command::FAILURE;
    }
}

#[AsCommand('report', 'Shows where the money went')]
final readonly class ReportCommand
{
    public function __construct(private Ledger $ledger) {}

    public function __invoke(SymfonyStyle $io, #[Argument('The month, such as 2027-01')] string $month): int
    {
        try {
            $report = new MonthlyReport($this->ledger->ofMonth(Expense::parseDate($month, 'Y-m')));
        } catch (InvalidArgumentException $problem) {
            $io->error($problem->getMessage());

            return Command::INVALID;
        }
        foreach ($report->byCategory as $category => $amount) {
            $percent = $report->percent($category);
            $io->writeln(sprintf('%-10s %10s  %s %d%%', $category, $amount, str_repeat('#', (int) ceil($percent / 4)), $percent));
        }
        $io->writeln(sprintf('%-10s %10s', 'total', $report->total));

        return Command::SUCCESS;
    }
}
