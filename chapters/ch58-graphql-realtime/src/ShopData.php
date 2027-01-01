<?php

declare(strict_types=1);

/** Pretend tables, and a log of the queries that a database would get. */
final class ShopData
{
    private const array CUSTOMERS = [
        1 => ['id' => 1, 'name' => 'Asha', 'email' => 'asha@example.com'],
        2 => ['id' => 2, 'name' => 'Ben', 'email' => 'ben@example.com'],
    ];
    private const array ORDERS = [
        ['id' => 11, 'total' => 799, 'customer_id' => 1],
        ['id' => 12, 'total' => 4500, 'customer_id' => 2],
        ['id' => 13, 'total' => 250, 'customer_id' => 1],
    ];

    /** @var list<string> */
    public array $queries = [];

    /** @var array<int, true> */
    private array $wanted = [];

    /** @var array<int, array<string, mixed>> */
    private array $loaded = [];

    /**
     * @param array{id: int, admin: bool} $user
     * @return list<array<string, mixed>>
     */
    public function orders(array $user, int $limit): array
    {
        $this->queries[] = "orders, at most $limit";
        $mine = array_filter(self::ORDERS, fn (array $o): bool => $user['admin'] || $o['customer_id'] === $user['id']);

        return array_slice(array_values($mine), 0, $limit);
    }

    public function wantCustomer(int $id): void
    {
        $this->wanted[$id] = true;
    }

    /** @return array<string, mixed> */
    public function customer(int $id): array
    {
        $missing = array_keys(array_diff_key($this->wanted, $this->loaded));
        if ($missing !== []) {
            $this->queries[] = 'customers ' . implode(', ', $missing);
            $this->loaded += array_intersect_key(self::CUSTOMERS, array_flip($missing));
        }

        return $this->loaded[$id];
    }
}
