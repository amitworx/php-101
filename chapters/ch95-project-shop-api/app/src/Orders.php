<?php

declare(strict_types=1);

namespace Shop;

use PDO;

final readonly class Orders
{
    public function __construct(private PDO $pdo) {}

    /**
     * Reserves the goods and writes the order down, or finds the one that this key already made.
     *
     * @param array<string, int> $quantities by SKU
     */
    public function place(int $customerId, string $key, array $quantities, int $now): int
    {
        ksort($quantities); // always the same order, so that two customers can't block each other
        $hash = hash('sha256', json_encode($quantities, JSON_THROW_ON_ERROR));

        return $this->inTransaction(function () use ($customerId, $key, $quantities, $hash, $now): int {
            $insert = $this->pdo->prepare('INSERT INTO orders (customer_id, idempotency_key, request_hash, created_at)
                VALUES (?, ?, ?, ?) ON CONFLICT DO NOTHING RETURNING id');
            $insert->execute([$customerId, $key, $hash, $now]);
            $id = $insert->fetchColumn();
            $insert->closeCursor();
            if ($id === false) {
                return $this->earlierOrder($customerId, $key, $hash);
            }
            $total = 0;
            foreach ($quantities as $sku => $quantity) {
                $total += $this->reserve((int) $id, (string) $sku, $quantity);
            }
            $this->pdo->prepare('UPDATE orders SET total = ? WHERE id = ?')->execute([$total, $id]);

            return (int) $id;
        });
    }

    /** @return array{id: int, customer_id: int, status: string, total: int, payment_id: ?string, payment_url: ?string} */
    public function get(int $id, int $customerId): array
    {
        $query = $this->pdo->prepare('SELECT id, customer_id, status, total, payment_id, payment_url FROM orders WHERE id = ? AND customer_id = ?');
        $query->execute([$id, $customerId]);

        return $query->fetch(PDO::FETCH_ASSOC) ?: throw new Problem(404, 'There is no such order.');
    }

    public function attachPayment(int $id, Payment $payment): void
    {
        $this->pdo->prepare('UPDATE orders SET payment_id = ?, payment_url = ? WHERE id = ?')->execute([$payment->id, $payment->url, $id]);
    }

    /** What the payment provider tells us. The same event twice changes nothing. */
    public function paymentReported(string $eventId, string $paymentId, bool $succeeded, int $amount): string
    {
        return $this->inTransaction(function () use ($eventId, $paymentId, $succeeded, $amount): string {
            $event = $this->pdo->prepare('INSERT INTO webhook_events (id) VALUES (?) ON CONFLICT DO NOTHING');
            $event->execute([$eventId]);
            if ($event->rowCount() === 0) {
                return 'already known';
            }
            $query = $this->pdo->prepare('SELECT id, status, total FROM orders WHERE payment_id = ?');
            $query->execute([$paymentId]);
            $order = $query->fetch(PDO::FETCH_ASSOC) ?: throw new Problem(404, 'There is no order for this payment.');
            if (!$succeeded) {
                return $this->cancel((int) $order['id']) ? 'cancelled' : 'ignored';
            }
            if ((int) $order['total'] !== $amount || $order['status'] === 'cancelled') {
                return 'needs a person'; // wrong amount, or paid too late: somebody has to look at it
            }
            $this->pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = ? AND status = 'pending'")->execute([$order['id']]);

            return 'paid';
        });
    }

    /** For a command that runs every few minutes. */
    public function cancelUnpaidBefore(int $time): int
    {
        $query = $this->pdo->prepare("SELECT id FROM orders WHERE status = 'pending' AND created_at < ?");
        $query->execute([$time]);

        return count(array_filter(
            $query->fetchAll(PDO::FETCH_COLUMN),
            fn (int $id): bool => $this->inTransaction(fn (): bool => $this->cancel($id)),
        ));
    }

    private function earlierOrder(int $customerId, string $key, string $hash): int
    {
        $query = $this->pdo->prepare('SELECT id, request_hash FROM orders WHERE customer_id = ? AND idempotency_key = ?');
        $query->execute([$customerId, $key]);
        $earlier = $query->fetch(PDO::FETCH_ASSOC);

        return $earlier['request_hash'] === $hash ? (int) $earlier['id']
            : throw new Problem(422, 'This Idempotency-Key was used for a different order.');
    }

    private function reserve(int $orderId, string $sku, int $quantity): int
    {
        // Checking and taking in one step: nobody can get in between
        $take = $this->pdo->prepare('UPDATE products SET stock = stock - ? WHERE sku = ? AND stock >= ? RETURNING price');
        $take->execute([$quantity, $sku, $quantity]);
        $price = $take->fetchColumn();
        $take->closeCursor();
        if ($price === false) {
            throw new Problem(409, "We don't have $quantity of \"$sku\".");
        }
        $this->pdo->prepare('INSERT INTO order_lines (order_id, sku, quantity, price) VALUES (?, ?, ?, ?)')->execute([$orderId, $sku, $quantity, $price]);

        return $price * $quantity;
    }

    private function cancel(int $id): bool
    {
        $cancel = $this->pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND status = 'pending'");
        $cancel->execute([$id]);
        if ($cancel->rowCount() === 0) {
            return false;
        }
        $this->pdo->prepare('UPDATE products SET stock = stock + (SELECT quantity FROM order_lines l WHERE l.order_id = :id AND l.sku = products.sku)
            WHERE sku IN (SELECT sku FROM order_lines WHERE order_id = :id)')->execute(['id' => $id]);

        return true;
    }

    /**
     * @template T
     * @param callable(): T $work
     * @return T
     */
    private function inTransaction(callable $work): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $result = $work();
            $this->pdo->commit();

            return $result;
        } catch (\Throwable $problem) {
            $this->pdo->rollBack();
            throw $problem;
        }
    }
}
