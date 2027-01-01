<?php

declare(strict_types=1);

require __DIR__ . '/src/database.php';

function deleteWithoutCity(PDO $pdo, int $expected, int $batchSize = 1000): int
{
    $found = (int) $pdo->query("SELECT COUNT(*) FROM contacts WHERE city = ''")->fetchColumn();
    if ($found !== $expected) {
        throw new DomainException("You expected $expected rows, but there are $found. Nothing was deleted.");
    }

    $deleted = 0;
    $query = $pdo->prepare("DELETE FROM contacts WHERE id IN (SELECT id FROM contacts WHERE city = '' LIMIT ?)");
    $query->bindValue(1, $batchSize, PDO::PARAM_INT);
    do {
        $query->execute();
        $deleted += $query->rowCount();
    } while ($query->rowCount() > 0);

    return $deleted;
}

$pdo = contactsDatabase();
$pdo->exec("INSERT INTO contacts (name, email) VALUES ('A', 'a@x'), ('B', 'b@x'), ('C', 'c@x')");
$pdo->exec("INSERT INTO contacts (name, email, city) VALUES ('D', 'd@x', 'Goa')");

try {
    deleteWithoutCity($pdo, expected: 2);
} catch (DomainException $problem) {
    echo $problem->getMessage(), "\n";
}
echo deleteWithoutCity($pdo, expected: 3, batchSize: 2), " deleted\n";
