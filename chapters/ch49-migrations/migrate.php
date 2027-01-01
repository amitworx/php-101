<?php

declare(strict_types=1);

require __DIR__ . '/src/Migrator.php';

$pdo = new PDO('sqlite::memory:');
$migrator = new Migrator($pdo, __DIR__ . '/migrations');

$columns = fn (): string => implode(', ', $pdo->query("SELECT name FROM pragma_table_info('customers')")->fetchAll(PDO::FETCH_COLUMN));

echo 'First run:  ', count($migrator->up()), " migrations\n";
echo 'Second run: ', count($migrator->up()), " migrations\n";
echo 'Customers:  ', $columns(), "\n";
echo 'Taken back: ', implode(', ', $migrator->down()), "\n";
echo 'Customers:  ', $columns(), "(the table is gone)\n";
