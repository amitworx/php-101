<?php

declare(strict_types=1);

interface Orders
{
    public function openTotal(int $userId): int;

    public function close(int $orderId): bool;
}

final readonly class SqlOrders implements Orders
{
    public function __construct(private PDO $pdo) {}

    public function openTotal(int $userId): int
    {
        $query = $this->pdo->prepare("SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = ? AND status = 'open'");
        $query->execute([$userId]);

        return (int) $query->fetchColumn();
    }

    public function close(int $orderId): bool
    {
        $query = $this->pdo->prepare("UPDATE orders SET status = 'closed' WHERE id = ? AND status = 'open'");
        $query->execute([$orderId]);

        return $query->rowCount() === 1;
    }
}
