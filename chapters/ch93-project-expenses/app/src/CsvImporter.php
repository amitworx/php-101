<?php

declare(strict_types=1);

namespace Expenses;

use InvalidArgumentException;
use RuntimeException;

final readonly class CsvImporter
{
    public function __construct(private Ledger $ledger) {}

    public function import(string $file): ImportResult
    {
        $handle = is_file($file) ? fopen($file, 'r') : false;
        if ($handle === false) {
            throw new RuntimeException("I can't read the file \"$file\".");
        }
        try {
            if (fgetcsv($handle, separator: ';', escape: '') !== ['Date', 'Text', 'Amount']) {
                throw new RuntimeException('This file does not look like the one from the bank.');
            }

            return $this->importRows($handle);
        } finally {
            fclose($handle);
        }
    }

    /** @param resource $handle */
    private function importRows($handle): ImportResult
    {
        [$added, $known, $errors, $seen] = [0, 0, [], []];
        for ($line = 2; ($row = fgetcsv($handle, separator: ';', escape: '')) !== false; $line++) {
            if ($row === [null]) {
                continue; // an empty line
            }
            try {
                [$date, $text, $amount] = count($row) === 3 ? $row : throw new InvalidArgumentException('There should be three columns.');
                if (!str_starts_with($amount, '-')) {
                    continue; // money that came in
                }
                $expense = new Expense(
                    Expense::parseDate($date, 'd/m/Y'),
                    Money::parse(substr($amount, 1)),
                    Category::guess($text),
                    $text,
                );
                $same = implode('|', $row);
                $seen[$same] = ($seen[$same] ?? 0) + 1;
                $this->ledger->add($expense, hash('sha256', "$same|$seen[$same]")) ? $added++ : $known++;
            } catch (InvalidArgumentException $problem) {
                $errors[] = "Line $line: {$problem->getMessage()}";
            }
        }

        return new ImportResult($added, $known, $errors);
    }
}
