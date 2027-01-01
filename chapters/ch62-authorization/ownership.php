<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$pdo->exec('CREATE TABLE invoices (id INTEGER PRIMARY KEY, user_id INTEGER, total INTEGER);
    INSERT INTO invoices VALUES (17, 1, 799), (18, 2, 99000)');

function unsafeInvoice(PDO $pdo, int $id): ?array
{
    $query = $pdo->prepare('SELECT * FROM invoices WHERE id = ?');
    $query->execute([$id]);

    return $query->fetch() ?: null;
}

function invoiceOf(PDO $pdo, int $userId, int $id): ?array
{
    $query = $pdo->prepare('SELECT * FROM invoices WHERE id = ? AND user_id = ?');
    $query->execute([$id, $userId]);

    return $query->fetch() ?: null;
}

$asha = 1;
echo 'Unsafe: ', json_encode(unsafeInvoice($pdo, 18)), "\n";
echo 'Safe:   ', json_encode(invoiceOf($pdo, $asha, 18)), "\n";
echo 'Own:    ', json_encode(invoiceOf($pdo, $asha, 17)), "\n";
