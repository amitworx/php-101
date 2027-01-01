<?php

declare(strict_types=1);

require __DIR__ . '/src/database.php';

/**
 * @param iterable<array{string, string, string}> $rows name, email and city
 * @return array{added: int, changed: int}
 */
function importContacts(PDO $pdo, iterable $rows, int $batchSize = 500): array
{
    $before = (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    $seen = 0;
    $flush = function (array $batch) use ($pdo): void {
        $marks = implode(', ', array_fill(0, count($batch), '(?, ?, ?)'));
        $pdo->prepare("INSERT INTO contacts (name, email, city) VALUES $marks
            ON CONFLICT (email) DO UPDATE SET name = excluded.name, city = excluded.city, version = version + 1
        ")->execute(array_merge(...$batch));
    };

    $pdo->beginTransaction();
    try {
        $batch = [];
        foreach ($rows as $row) {
            $batch[] = $row;
            $seen++;
            if (count($batch) === $batchSize) {
                $flush($batch);
                $batch = [];
            }
        }
        if ($batch !== []) {
            $flush($batch);
        }
        $pdo->commit();
    } catch (Throwable $problem) {
        $pdo->rollBack();
        throw $problem;
    }
    $added = (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn() - $before;

    return ['added' => $added, 'changed' => $seen - $added];
}

$people = (function (int $from, int $to): Generator {
    for ($i = $from; $i <= $to; $i++) {
        yield ["Person $i", "person$i@example.com", 'Pune'];
    }
});

$pdo = contactsDatabase();
echo json_encode(importContacts($pdo, $people(1, 1200))), "\n";
echo json_encode(importContacts($pdo, $people(1101, 1300))), "\n";
