<?php

declare(strict_types=1);

namespace Tasklight;

use PDO;

enum Plan: string
{
    case Free = 'free';
    case Team = 'team';

    public function maxProjects(): int
    {
        return match ($this) {
            self::Free => 2,
            self::Team => 200,
        };
    }
}

final readonly class Tenant
{
    private const int GRACE_SECONDS = 7 * 86400;

    public function __construct(public int $id, public string $slug, private Plan $booked, private ?int $paidUntil) {}

    /** What the tenant may use right now. After a missed payment, there is a week of grace. */
    public function plan(int $now): Plan
    {
        return $this->paidUntil !== null && $now <= $this->paidUntil + self::GRACE_SECONDS ? $this->booked : Plan::Free;
    }

    public function shouldBeReminded(int $now): bool
    {
        return $this->booked !== Plan::Free && $now > $this->paidUntil && $this->plan($now) !== Plan::Free;
    }
}

final readonly class Tenants
{
    private const string DOMAIN = '.tasklight.example';

    public function __construct(private PDO $pdo) {}

    public function fromHost(string $host): ?Tenant
    {
        $host = strtolower($host);

        return str_ends_with($host, self::DOMAIN) ? $this->find('slug', substr($host, 0, -strlen(self::DOMAIN))) : null;
    }

    public function byId(int $id): ?Tenant
    {
        return $this->find('id', $id);
    }

    /** @param 'slug'|'id' $column */
    private function find(string $column, string|int $value): ?Tenant
    {
        $query = $this->pdo->prepare("SELECT id, slug, plan, paid_until FROM tenants WHERE $column = ?");
        $query->execute([$value]);
        $row = $query->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : new Tenant((int) $row['id'], $row['slug'], Plan::from($row['plan']), $row['paid_until'] === null ? null : (int) $row['paid_until']);
    }
}
