<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../../tools/postgres.php';

// 1. a) and c). A mail can't be rolled back, so b) is sent after the commit.

// 2. The condition is part of the change. rowCount() says 1 for the first and 0 for everyone else.
$pdo = postgres();
$pdo->exec("CREATE TABLE vouchers (code text PRIMARY KEY, used_at timestamptz)");
$pdo->exec("INSERT INTO vouchers VALUES ('TEA10', NULL)");
function useVoucher(PDO $pdo, string $code): bool
{
    $query = $pdo->prepare('UPDATE vouchers SET used_at = now() WHERE code = ? AND used_at IS NULL');
    $query->execute([$code]);

    return $query->rowCount() === 1;
}
assert(useVoucher($pdo, 'TEA10') && !useVoucher($pdo, 'TEA10') && !useVoucher($pdo, 'NOPE'));

// 3. Both read 0, and both write 1.
$other = postgres();
$pdo->exec('CREATE TABLE counter (n integer NOT NULL)');
$pdo->exec('INSERT INTO counter VALUES (0)');
$read = fn (PDO $who): int => $who->query('SELECT n FROM counter')->fetchColumn();
$a = $read($pdo);
$b = $read($other);
$pdo->exec('UPDATE counter SET n = ' . ($a + 1));
$other->exec('UPDATE counter SET n = ' . ($b + 1));
assert($read($pdo) === 1);
$pdo->exec('UPDATE counter SET n = n + 1');
$other->exec('UPDATE counter SET n = n + 1');
assert($read($pdo) === 3);

// 4. The lower number first, whichever way the money goes.
/** @return array{int, int} */
function inLockOrder(int $a, int $b): array
{
    return [min($a, $b), max($a, $b)];
}
function transfer(PDO $pdo, int $from, int $to, int $amount): void
{
    $pdo->beginTransaction();
    try {
        $lock = $pdo->prepare('SELECT 1 FROM accounts WHERE id = ? FOR UPDATE');
        foreach (inLockOrder($from, $to) as $id) {
            $lock->execute([$id]);
        }
        $change = $pdo->prepare('UPDATE accounts SET balance = balance + ? WHERE id = ?');
        $change->execute([-$amount, $from]);
        $change->execute([$amount, $to]);
        $pdo->commit();
    } catch (Throwable $problem) {
        $pdo->rollBack();
        throw $problem;
    }
}
$pdo->exec('CREATE TABLE accounts (id integer PRIMARY KEY, balance integer NOT NULL)');
$pdo->exec('INSERT INTO accounts VALUES (1, 100), (2, 100)');
transfer($pdo, 2, 1, 30);
assert(inLockOrder(2, 1) === [1, 2]);
assert($pdo->query('SELECT balance FROM accounts ORDER BY id')->fetchAll(PDO::FETCH_COLUMN) === [130, 70]);

echo "All checks passed.\n";
