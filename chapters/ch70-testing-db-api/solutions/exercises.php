<?php

declare(strict_types=1);

require __DIR__ . '/../src/TestDatabase.php';
require __DIR__ . '/../src/factories.php';
require __DIR__ . '/../src/SqlOrders.php';

// 1. COALESCE in the SQL makes the null a 0.
$pdo = TestDatabase::connect();
$orders = new SqlOrders($pdo);
assert($orders->openTotal(aUser($pdo)) === 0);

// 2. A small factory on top of the big one.
function aClosedOrder(PDO $pdo, int|string ...$with): int
{
    return anOrder($pdo, ...['status' => 'closed', ...$with]);
}
$asha = aUser($pdo);
$id = aClosedOrder($pdo, user_id: $asha, total: 70);
assert($orders->openTotal($asha) === 0 && !$orders->close($id));

// 3. testClosesOnlyOnce: the second call would change a row again and return true.

// 4. Everything that answers without a login has to be on the list.
/**
 * @param list<string> $routes
 * @param callable(string): int $statusWithoutLogin
 * @param list<string> $public
 * @return list<string>
 */
function unprotectedRoutes(array $routes, callable $statusWithoutLogin, array $public): array
{
    return array_values(array_filter(
        array_diff($routes, $public),
        fn (string $route): bool => !in_array($statusWithoutLogin($route), [401, 403], true),
    ));
}
$status = fn (string $route): int => ['/' => 200, '/login' => 200, '/orders' => 401, '/reports' => 200][$route];
assert(unprotectedRoutes(['/', '/login', '/orders', '/reports'], $status, ['/', '/login']) === ['/reports']);

echo "All checks passed.\n";
