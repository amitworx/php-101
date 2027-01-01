<?php

declare(strict_types=1);

// 1. One question for all: SELECT p.id, p.name, AVG(r.stars) AS stars FROM products p
//    LEFT JOIN reviews r ON r.product_id = p.id GROUP BY p.id, p.name. And an index on reviews (product_id).

// 2. The last portion may be smaller.
/**
 * @template T
 * @param iterable<T> $items
 * @return Generator<int, list<T>>
 */
function batches(iterable $items, int $size): Generator
{
    $batch = [];
    foreach ($items as $item) {
        $batch[] = $item;
        if (count($batch) === $size) {
            yield $batch;
            $batch = [];
        }
    }
    if ($batch !== []) {
        yield $batch;
    }
}
assert(iterator_to_array(batches(new ArrayIterator([1, 2, 3, 4, 5]), 2)) === [[1, 2], [3, 4], [5]]);
assert(iterator_to_array(batches([], 2)) === []);

// 3. First the database, with an index or fewer queries: perhaps 600 -> 60. Then a cache of an hour for the rate:
//    150 -> 1. So about 110 ms. The 50 ms in PHP aren't worth the trouble any more.

// 4. Group by path first, then take the percentile.
/**
 * @param list<string> $log
 * @return array<string, int>
 */
function slowest(array $log, int $count): array
{
    $times = [];
    foreach ($log as $line) {
        [$method, $path, $milliseconds] = explode(' ', $line);
        $times["$method $path"][] = (int) $milliseconds;
    }
    $p95 = array_map(function (array $list): int {
        sort($list);

        return $list[(int) ceil(count($list) * 0.95) - 1];
    }, $times);
    arsort($p95);

    return array_slice($p95, 0, $count);
}
assert(slowest(['GET /a 10', 'GET /a 900', 'GET /b 300', 'GET /c 20'], 2) === ['GET /a' => 900, 'GET /b' => 300]);

echo "All checks passed.\n";
