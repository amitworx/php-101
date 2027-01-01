<?php

declare(strict_types=1);

final readonly class Migrator
{
    public function __construct(private PDO $pdo, private string $folder)
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS migrations (name TEXT PRIMARY KEY, batch INTEGER NOT NULL)');
    }

    /** Runs everything that hasn't run yet. @return list<string> */
    public function up(): array
    {
        $done = $this->pdo->query('SELECT name FROM migrations')->fetchAll(PDO::FETCH_COLUMN);
        $batch = 1 + (int) $this->pdo->query('SELECT MAX(batch) FROM migrations')->fetchColumn();
        $ran = [];
        foreach (glob("$this->folder/*.php") as $file) {
            $name = basename($file, '.php');
            if (in_array($name, $done, true)) {
                continue;
            }
            $this->step((require $file)['up'], 'INSERT INTO migrations (name, batch) VALUES (?, ?)', [$name, $batch]);
            $ran[] = $name;
        }

        return $ran;
    }

    /** Takes back the last batch. @return list<string> */
    public function down(): array
    {
        $last = $this->pdo->query(
            'SELECT name FROM migrations WHERE batch = (SELECT MAX(batch) FROM migrations) ORDER BY name DESC',
        )->fetchAll(PDO::FETCH_COLUMN);
        foreach ($last as $name) {
            $this->step((require "$this->folder/$name.php")['down'], 'DELETE FROM migrations WHERE name = ?', [$name]);
        }

        return $last;
    }

    /** @param list<mixed> $values */
    private function step(string $sql, string $note, array $values): void
    {
        $this->pdo->beginTransaction();
        try {
            $this->pdo->exec($sql);
            $this->pdo->prepare($note)->execute($values);
            $this->pdo->commit();
        } catch (Throwable $problem) {
            $this->pdo->rollBack();
            throw $problem;
        }
    }
}
