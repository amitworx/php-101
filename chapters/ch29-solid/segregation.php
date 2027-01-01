<?php

declare(strict_types=1);

interface ReadsOrders
{
    public function find(int $id): ?string;
}

interface SavesOrders
{
    public function save(int $id, string $order): void;
}

final class MemoryOrders implements ReadsOrders, SavesOrders
{
    /** @var array<int, string> */
    private array $orders = [];

    public function find(int $id): ?string { return $this->orders[$id] ?? null; }

    public function save(int $id, string $order): void { $this->orders[$id] = $order; }
}

final readonly class Archive implements ReadsOrders
{
    public function find(int $id): ?string { return $id < 100 ? "old order $id" : null; }
}

function show(ReadsOrders $orders, int $id): string
{
    return $orders->find($id) ?? 'not found';
}

$orders = new MemoryOrders();
$orders->save(101, 'two lamps');
echo show($orders, 101), ', ', show(new Archive(), 7), "\n";
