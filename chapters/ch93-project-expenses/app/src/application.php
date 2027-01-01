<?php

declare(strict_types=1);

namespace Expenses;

use PDO;
use Symfony\Component\Console\Application;

require_once __DIR__ . '/../../../../vendor/autoload.php';
foreach (['Money', 'Category', 'Expense', 'Ledger', 'ImportResult', 'CsvImporter', 'MonthlyReport', 'Command/commands'] as $file) {
    require_once __DIR__ . "/$file.php";
}

function application(string $database): Application
{
    $ledger = new Ledger(new PDO("sqlite:$database"));
    $application = new Application('Expenses', '1.0');
    $application->setAutoExit(false);
    foreach ([new Command\AddCommand($ledger), new Command\ImportCommand(new CsvImporter($ledger)), new Command\ReportCommand($ledger)] as $command) {
        $application->addCommand($command);
    }

    return $application;
}
