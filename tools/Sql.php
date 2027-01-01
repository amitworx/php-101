<?php

declare(strict_types=1);

/** Runs SQL and prints the result as a small table, so that the book can show it. */
final readonly class Sql
{
    public PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? new PDO('sqlite::memory:');
        if ($pdo === null) {
            $this->pdo->exec('PRAGMA foreign_keys = ON');
        }
    }

    /** Runs one or more statements without showing anything. */
    public function run(string $sql): void
    {
        $this->pdo->exec($sql);
    }

    /** Runs one query and prints its rows. */
    public function show(string $sql): void
    {
        $query = $this->pdo->query($sql);
        $rows = $query->fetchAll(PDO::FETCH_ASSOC);
        if ($rows === []) {
            echo "(no rows)\n\n";

            return;
        }
        $text = fn (mixed $v): string => match (true) {
            $v === null => 'NULL',
            is_bool($v) => $v ? 'true' : 'false',
            default => (string) $v,
        };
        $names = array_keys($rows[0]);
        $widths = array_map(
            fn (string $n): int => max(mb_strlen($n), ...array_map(fn (array $r): int => mb_strlen($text($r[$n])), $rows)),
            $names,
        );
        $line = fn (array $cells): string => rtrim(implode(' | ', array_map(mb_str_pad(...), $cells, $widths)));
        echo $line($names), "\n", implode('-+-', array_map(fn (int $w): string => str_repeat('-', $w), $widths)), "\n";
        foreach ($rows as $row) {
            echo $line(array_map($text, array_values($row))), "\n";
        }
        echo "\n";
    }

    /** Tries a statement and prints the error, if there is one. */
    public function attempt(string $sql): void
    {
        try {
            $this->pdo->exec($sql);
            echo "It worked.\n";
        } catch (PDOException $problem) {
            echo $problem->getMessage(), "\n";
        }
    }
}
