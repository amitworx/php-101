<?php

declare(strict_types=1);

use Symfony\Component\Console\Application;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Style\SymfonyStyle;

require __DIR__ . '/../../vendor/autoload.php';

#[AsCommand(name: 'tip', description: 'Works out the tip for a bill')]
final class TipCommand
{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('The bill in rupees')] int $bill,
        #[Option('The tip in per cent')] int $percent = 10,
    ): int {
        if ($bill < 0) {
            $io->error('A bill can\'t be negative.');

            return Command::INVALID;
        }

        $tip = intdiv($bill * $percent, 100);
        $io->table(['Bill', 'Tip', 'Total'], [[$bill, $tip, $bill + $tip]]);

        return Command::SUCCESS;
    }
}

$app = new Application('Little Helpers', '1.0');
$app->addCommand(new TipCommand());
$app->setAutoExit(false);

// In your own tool, leave the argument out: run() then reads the command line.
$app->run(new ArrayInput(['command' => 'tip', 'bill' => 850, '--percent' => 12]));
