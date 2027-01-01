<?php

declare(strict_types=1);

namespace Tasklight;

use PDO;

final readonly class Queue
{
    public function __construct(private PDO $pdo, private Tenant $tenant) {}

    /** @param array<string, mixed> $data */
    public function add(string $type, array $data, int $runAt): void
    {
        $this->pdo->prepare('INSERT INTO jobs (tenant_id, type, data, run_at) VALUES (?, ?, ?, ?)')
            ->execute([$this->tenant->id, $type, json_encode($data, JSON_THROW_ON_ERROR), $runAt]);
    }
}

final readonly class Worker
{
    private const int MOST_ATTEMPTS = 3;

    /** @param array<string, callable(Tenant, array<string, mixed>): void> $handlers */
    public function __construct(private PDO $pdo, private Tenants $tenants, private array $handlers) {}

    /** Does one job. Returns what happened, or null if there was nothing to do. */
    public function runOne(int $now): ?string
    {
        // The tenant with the fewest waiting jobs comes first, so that a big one can't block the small ones
        $job = $this->pdo->prepare('SELECT j.id, j.tenant_id, j.type, j.data, j.attempts FROM jobs j
            WHERE j.run_at <= :now AND j.attempts < :most
            ORDER BY (SELECT COUNT(*) FROM jobs w WHERE w.tenant_id = j.tenant_id), j.id LIMIT 1');
        $job->execute(['now' => $now, 'most' => self::MOST_ATTEMPTS]);
        $row = $job->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }
        $tenant = $this->tenants->byId((int) $row['tenant_id']);
        try {
            ($this->handlers[$row['type']])($tenant, json_decode($row['data'], true, flags: JSON_THROW_ON_ERROR));
            $this->pdo->prepare('DELETE FROM jobs WHERE id = ? AND tenant_id = ?')->execute([$row['id'], $tenant->id]);

            return "$tenant->slug: $row[type] done";
        } catch (\Throwable $problem) {
            $this->pdo->prepare('UPDATE jobs SET attempts = attempts + 1, run_at = ? WHERE id = ? AND tenant_id = ?')
                ->execute([$now + 60 * 2 ** (int) $row['attempts'], $row['id'], $tenant->id]);

            return "$tenant->slug: $row[type] failed, {$problem->getMessage()}";
        }
    }
}
