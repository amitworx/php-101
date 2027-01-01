<?php

declare(strict_types=1);

namespace Tasklight;

use PDO;

final readonly class AuditLog
{
    public function __construct(private PDO $pdo, private Tenant $tenant, #[\SensitiveParameter] private string $key) {}

    public function write(string $who, string $what, int $now): void
    {
        $query = $this->pdo->prepare('SELECT hash FROM audit_log WHERE tenant_id = ? ORDER BY id DESC LIMIT 1');
        $query->execute([$this->tenant->id]);
        $hash = $this->hash((string) $query->fetchColumn(), $now, $who, $what);
        $this->pdo->prepare('INSERT INTO audit_log (tenant_id, at, who, what, hash) VALUES (?, ?, ?, ?, ?)')
            ->execute([$this->tenant->id, $now, $who, $what, $hash]);
    }

    /** @return list<array{at: int, who: string, what: string, hash: string}> */
    public function entries(): array
    {
        $query = $this->pdo->prepare('SELECT at, who, what, hash FROM audit_log WHERE tenant_id = ? ORDER BY id');
        $query->execute([$this->tenant->id]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function isUntouched(): bool
    {
        $previous = '';
        foreach ($this->entries() as $entry) {
            $expected = $this->hash($previous, $entry['at'], $entry['who'], $entry['what']);
            if (!hash_equals($expected, $entry['hash'])) {
                return false;
            }
            $previous = $entry['hash'];
        }

        return true;
    }

    private function hash(string $previous, int $at, string $who, string $what): string
    {
        return hash_hmac('sha256', json_encode([$this->tenant->id, $previous, $at, $who, $what], JSON_THROW_ON_ERROR), $this->key);
    }
}
