<?php

declare(strict_types=1);

use Library\Application\ReturnBook;
use Library\Infrastructure\{ScreenMessages, SqlLoans};

foreach (['Domain/Loan', 'Application/ports', 'Application/ReturnBook', 'Infrastructure/adapters'] as $file) {
    require __DIR__ . "/src/$file.php";
}

// The composition root: the only place that knows everybody
$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE loans (id INTEGER PRIMARY KEY, reader TEXT, book TEXT, due_at TEXT, returned_at TEXT);
    INSERT INTO loans VALUES (1, 'Asha', 'Birds of the Coast', '2027-01-10', NULL), (2, 'Ben', 'Bread at Home', '2027-01-20', NULL)");
$returnBook = new ReturnBook(new SqlLoans($pdo), new ScreenMessages());

/** @param array<string, string> $post */
function webPage(ReturnBook $returnBook, array $post, DateTimeImmutable $today): string
{
    try {
        $fee = $returnBook((int) ($post['loan'] ?? 0), $today);

        return '<h1>Thank you!</h1>' . ($fee > 0 ? "<p>Please pay $fee rupees.</p>" : '');
    } catch (DomainException $problem) {
        return '<p role="alert">' . htmlspecialchars($problem->getMessage()) . '</p>';
    }
}

/** @param list<string> $arguments */
function command(ReturnBook $returnBook, array $arguments, DateTimeImmutable $today): string
{
    return 'Returned. Fee: ' . $returnBook((int) $arguments[0], $today);
}

$today = new DateTimeImmutable('2027-01-15');
echo webPage($returnBook, ['loan' => '1'], $today), "\n";
echo webPage($returnBook, ['loan' => '1'], $today), "\n";
echo command($returnBook, ['2'], $today), "\n";
