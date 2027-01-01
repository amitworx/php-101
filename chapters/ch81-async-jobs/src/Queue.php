<?php

declare(strict_types=1);

final readonly class Job
{
    /** @param array<string, mixed> $data */
    public function __construct(public int $id, public string $type, public array $data, public int $attempts) {}
}

/** A queue in PostgreSQL. Times come from outside, so that we can test it. */
final readonly class Queue
{
    public const int MOST_ATTEMPTS = 4;

    public function __construct(private PDO $pdo) {}

    public function createTable(): void
    {
        $this->pdo->exec("CREATE TABLE jobs (
            id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
            type text NOT NULL,
            data jsonb NOT NULL,
            attempts int NOT NULL DEFAULT 0,
            run_at timestamptz NOT NULL,
            status text NOT NULL DEFAULT 'waiting' CHECK (status IN ('waiting', 'running', 'dead')),
            last_error text)");
        $this->pdo->exec("CREATE INDEX jobs_waiting ON jobs (run_at) WHERE status = 'waiting'");
    }

    /** @param array<string, mixed> $data */
    public function push(string $type, array $data, DateTimeImmutable $runAt): void
    {
        $this->pdo->prepare('INSERT INTO jobs (type, data, run_at) VALUES (?, ?, ?)')
            ->execute([$type, json_encode($data, JSON_THROW_ON_ERROR), $runAt->format(DATE_ATOM)]);
    }

    public function take(DateTimeImmutable $now): ?Job
    {
        $query = $this->pdo->prepare("UPDATE jobs SET status = 'running', attempts = attempts + 1
            WHERE id = (SELECT id FROM jobs WHERE status = 'waiting' AND run_at <= ?
                ORDER BY run_at, id LIMIT 1 FOR UPDATE SKIP LOCKED)
            RETURNING id, type, data, attempts");
        $query->execute([$now->format(DATE_ATOM)]);
        $row = $query->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null
            : new Job((int) $row['id'], $row['type'], json_decode($row['data'], true, flags: JSON_THROW_ON_ERROR), (int) $row['attempts']);
    }

    public function done(Job $job): void
    {
        $this->pdo->prepare('DELETE FROM jobs WHERE id = ?')->execute([$job->id]);
    }

    public function failed(Job $job, Throwable $problem, DateTimeImmutable $now): string
    {
        $dead = $job->attempts >= self::MOST_ATTEMPTS;
        $next = $now->modify('+' . self::pause($job->attempts) . ' seconds');
        $this->pdo->prepare('UPDATE jobs SET status = ?, run_at = ?, last_error = ? WHERE id = ?')
            ->execute([$dead ? 'dead' : 'waiting', $next->format(DATE_ATOM), $problem->getMessage(), $job->id]);

        return $dead ? 'dead' : 'next try at ' . $next->format('H:i:s');
    }

    /** 10 seconds, 1 minute, 6 minutes ... */
    public static function pause(int $attempts): int
    {
        return 10 * 6 ** ($attempts - 1);
    }
}
