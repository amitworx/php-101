<?php

declare(strict_types=1);

// 1. Only null means "not rated". Without any ratings, there is no average.
/** @param list<?int> $ratings */
function average(array $ratings): ?float
{
    $given = array_filter($ratings, fn (?int $rating): bool => $rating !== null);

    return $given === [] ? null : round(array_sum($given) / count($given), 1);
}
assert(average([5, null, 4]) === 4.5 && average([5, 0, 4]) === 3.0 && average([]) === null && average([null]) === null);

// 2. Put each opening one on a pile. A closing one must match the one on top.
function matches(string $text): bool
{
    $pairs = [')' => '(', ']' => '[', '}' => '{'];
    $pile = [];
    foreach (str_split($text) as $sign) {
        if (in_array($sign, $pairs, true)) {
            $pile[] = $sign;
        } elseif (isset($pairs[$sign]) && array_pop($pile) !== $pairs[$sign]) {
            return false;
        }
    }

    return $pile === [];
}
assert(matches('({[]})') && matches('') && matches('if (a[1]) { b(); }'));
assert(!matches('([)]') && !matches('((') && !matches(')'));

// 3. The heart of it: the owner is part of the condition, the values are bound, and the tax is counted in paise.
final readonly class OrderPage
{
    private const int TAX_PERCENT = 18;

    public function __construct(private PDO $pdo) {}

    public function show(int $orderId, int $customerId): ?string
    {
        $query = $this->pdo->prepare('SELECT name, total FROM orders WHERE id = ? AND customer_id = ?');
        $query->execute([$orderId, $customerId]);
        $order = $query->fetch(PDO::FETCH_ASSOC);
        if ($order === false) {
            return null; // the controller makes a 404 out of it
        }
        $paise = intdiv($order['total'] * (100 + self::TAX_PERCENT) + 50, 100);

        return sprintf('<h1>Order for %s</h1><p>Total: %s</p>', htmlspecialchars($order['name']), number_format($paise / 100, 2));
    }

    /** Only after a POST with a checked CSRF token. The mail goes into the queue. */
    public function delete(int $orderId, int $customerId): bool
    {
        $delete = $this->pdo->prepare('DELETE FROM orders WHERE id = ? AND customer_id = ?');
        $delete->execute([$orderId, $customerId]);

        return $delete->rowCount() === 1;
    }
}
$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE orders (id INTEGER PRIMARY KEY, customer_id INTEGER, name TEXT, total INTEGER);
    INSERT INTO orders VALUES (1, 10, '<Asha>', 10000)");
$page = new OrderPage($pdo);
assert($page->show(1, 10) === '<h1>Order for &lt;Asha&gt;</h1><p>Total: 118.00</p>');
assert($page->show(1, 11) === null && !$page->delete(1, 11) && $page->delete(1, 10));

// 4. Where they hesitate, something's missing in the README, and not in the person.

echo "All checks passed.\n";
