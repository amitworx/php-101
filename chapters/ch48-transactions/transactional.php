<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

/**
 * @template T
 * @param callable(PDO): T $work
 * @return T
 */
function transactional(PDO $pdo, callable $work): mixed
{
    $pdo->beginTransaction();
    try {
        $result = $work($pdo);
        $pdo->commit();

        return $result;
    } catch (Throwable $problem) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $problem;
    }
}

$pdo = postgres();
$pdo->exec('CREATE TABLE notes (id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY, text text NOT NULL)');

$id = transactional($pdo, function (PDO $pdo): int {
    $pdo->exec("INSERT INTO notes (text) VALUES ('first')");

    return $pdo->query("INSERT INTO notes (text) VALUES ('second') RETURNING id")->fetchColumn();
});
echo "Note $id saved, ", $pdo->query('SELECT COUNT(*) FROM notes')->fetchColumn(), " in total\n";
