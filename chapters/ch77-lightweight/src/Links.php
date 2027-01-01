<?php

declare(strict_types=1);

final readonly class Links
{
    public function __construct(private PDO $pdo)
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS links (code TEXT PRIMARY KEY, url TEXT NOT NULL, clicks INTEGER NOT NULL DEFAULT 0)');
    }

    public function add(string $url): string
    {
        $parts = parse_url($url);
        if (!in_array($parts['scheme'] ?? '', ['http', 'https'], true) || !isset($parts['host'])) {
            throw new DomainException('Only complete web addresses, please.');
        }
        $code = substr(strtr(base64_encode(hash('xxh3', $url, binary: true)), '+/', '-_'), 0, 7);
        $this->pdo->prepare('INSERT INTO links (code, url) VALUES (?, ?) ON CONFLICT DO NOTHING')->execute([$code, $url]);

        return $code;
    }

    public function follow(string $code): ?string
    {
        $query = $this->pdo->prepare('UPDATE links SET clicks = clicks + 1 WHERE code = ? RETURNING url');
        $query->execute([$code]);

        return $query->fetchColumn() ?: null;
    }
}
