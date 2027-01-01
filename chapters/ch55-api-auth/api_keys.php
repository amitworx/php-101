<?php

declare(strict_types=1);

final readonly class ApiKeys
{
    public function __construct(private PDO $pdo)
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS api_keys (
            id TEXT PRIMARY KEY, hash TEXT NOT NULL, owner TEXT NOT NULL, scopes TEXT NOT NULL,
            expires_at INTEGER NOT NULL, revoked INTEGER NOT NULL DEFAULT 0)');
    }

    /** @param list<string> $scopes */
    public function create(string $owner, array $scopes, int $expiresAt): string
    {
        $id = bin2hex(random_bytes(6));
        $secret = bin2hex(random_bytes(32));
        $this->pdo->prepare('INSERT INTO api_keys (id, hash, owner, scopes, expires_at) VALUES (?, ?, ?, ?, ?)')
            ->execute([$id, hash('sha256', $secret), $owner, implode(' ', $scopes), $expiresAt]);

        return "shop_{$id}_$secret";
    }

    /** @return array{owner: string, scopes: list<string>}|null */
    public function check(string $key, int $now): ?array
    {
        if (preg_match('/^shop_([0-9a-f]{12})_([0-9a-f]{64})$/D', $key, $m) !== 1) {
            return null;
        }
        $query = $this->pdo->prepare('SELECT * FROM api_keys WHERE id = ? AND revoked = 0 AND expires_at > ?');
        $query->execute([$m[1], $now]);
        $row = $query->fetch(PDO::FETCH_ASSOC);
        if ($row === false || !hash_equals($row['hash'], hash('sha256', $m[2]))) {
            return null;
        }

        return ['owner' => $row['owner'], 'scopes' => explode(' ', $row['scopes'])];
    }

    public function revoke(string $id): void
    {
        $this->pdo->prepare('UPDATE api_keys SET revoked = 1 WHERE id = ?')->execute([$id]);
    }
}

$keys = new ApiKeys(new PDO('sqlite::memory:'));
$key = $keys->create('Partner Ltd', ['orders:read', 'orders:write'], expiresAt: 2000);

echo strlen($key), ' characters, starting with ', substr($key, 0, 5), "\n";
echo json_encode($keys->check($key, now: 1000)), "\n";
var_dump($keys->check($key, now: 3000), $keys->check(substr($key, 0, -1) . 'x', now: 1000));
$keys->revoke(explode('_', $key)[1]);
var_dump($keys->check($key, now: 1000));
