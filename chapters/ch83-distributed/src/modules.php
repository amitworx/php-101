<?php

declare(strict_types=1);

namespace Shop\Catalogue {
    /** The door of this module. Everything else in here is private. */
    interface PriceList
    {
        public function priceOf(string $product): int;
    }

    /** @internal */
    final readonly class SqlPriceList implements PriceList
    {
        public function __construct(private \PDO $pdo) {}

        public function priceOf(string $product): int
        {
            $query = $this->pdo->prepare('SELECT price FROM catalogue_products WHERE slug = ?');
            $query->execute([$product]);

            return (int) ($query->fetchColumn() ?: throw new \DomainException("Unknown product: $product"));
        }
    }
}

namespace Shop\Orders {
    use Shop\Catalogue\PriceList;

    final readonly class OrderPlaced
    {
        public function __construct(public int $orderId, public string $customer, public int $total) {}
    }

    final readonly class PlaceOrder
    {
        /** @param \Closure(OrderPlaced): void $publish */
        public function __construct(private \PDO $pdo, private PriceList $prices, private \Closure $publish) {}

        /** @param array<string, int> $products */
        public function __invoke(string $customer, array $products): int
        {
            $total = 0;
            foreach ($products as $product => $pieces) {
                $total += $this->prices->priceOf($product) * $pieces;
            }
            $this->pdo->prepare('INSERT INTO orders_orders (customer, total) VALUES (?, ?)')->execute([$customer, $total]);
            ($this->publish)(new OrderPlaced($id = (int) $this->pdo->lastInsertId(), $customer, $total));

            return $id;
        }
    }
}

namespace Shop\Billing {
    use Shop\Orders\OrderPlaced;

    final readonly class CreateInvoice
    {
        public function __construct(private \PDO $pdo) {}

        public function __invoke(OrderPlaced $event): void
        {
            $this->pdo->prepare('INSERT INTO billing_invoices (order_id, customer, amount) VALUES (?, ?, ?)')
                ->execute([$event->orderId, $event->customer, $event->total]);
        }
    }
}
