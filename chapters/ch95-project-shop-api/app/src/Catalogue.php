<?php

declare(strict_types=1);

namespace Shop;

use PDO;

final readonly class Catalogue
{
    public function __construct(private PDO $pdo) {}

    /** @return array{products: list<array{sku: string, name: string, price: int, available: bool}>, next: ?string} */
    public function page(string $after, int $size): array
    {
        $query = $this->pdo->prepare('SELECT sku, name, price, stock > 0 AS available FROM products WHERE sku > ? ORDER BY sku LIMIT ?');
        $query->bindValue(1, $after);
        $query->bindValue(2, $size + 1, PDO::PARAM_INT); // one more, to see if there's another page
        $query->execute();
        $rows = array_map(
            fn (array $row): array => ['price' => (int) $row['price'], 'available' => (bool) $row['available']] + $row,
            $query->fetchAll(PDO::FETCH_ASSOC),
        );
        $hasMore = count($rows) > $size;
        $products = array_slice($rows, 0, $size);

        return ['products' => $products, 'next' => $hasMore ? $products[$size - 1]['sku'] : null];
    }
}
