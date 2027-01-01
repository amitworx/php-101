<?php

declare(strict_types=1);

require __DIR__ . '/app/src/application.php';

use Symfony\Component\Console\Tester\ApplicationTester;

$terminal = new ApplicationTester(Expenses\application(':memory:'));
$type = function (array $input) use ($terminal): void {
    $words = array_map(fn (string $name, string $value): string => str_starts_with($name, '--') ? "$name=$value" : $value, array_keys($input), $input);
    echo '> expenses ', implode(' ', $words), "\n";
    $terminal->run($input);
    echo rtrim(str_replace("\r", '', $terminal->getDisplay())), "\n\n";
};

$type(['command' => 'add', 'amount' => '249.50', 'category' => 'food', 'note' => 'Lunch', '--on' => '2027-01-12']);
$type(['command' => 'add', 'amount' => 'much', 'category' => 'food', 'note' => 'Dinner']);
$file = __DIR__ . '/app/bank.csv';
foreach ([1, 2] as $time) {
    $terminal->run(['command' => 'import', 'file' => $file]);
    echo "> expenses import bank.csv\n", str_replace("\r", '', $terminal->getDisplay()), "\n";
}
$type(['command' => 'report', 'month' => '2027-01']);
