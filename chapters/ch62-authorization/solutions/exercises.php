<?php

declare(strict_types=1);

// 1. Two lines in one place: the case in the enum, and its line in the match. Without the second one,
//    PHP throws an UnhandledMatchError, so you can't forget it.

// 2. The time comes in from outside, so the rule can be tested.
final readonly class Order
{
    public function __construct(public int $customerId, public int $placedAt, public bool $shipped = false) {}
}
function mayCancel(Order $order, int $userId, bool $isSupport, int $now): bool
{
    if ($order->shipped) {
        return false;
    }

    return $isSupport || ($order->customerId === $userId && $now - $order->placedAt < 24 * 3600);
}
$order = new Order(customerId: 1, placedAt: 0);
assert(mayCancel($order, 1, false, 3600) && !mayCancel($order, 1, false, 90_000) && !mayCancel($order, 2, false, 3600));
assert(mayCancel($order, 9, true, 90_000) && !mayCancel(new Order(1, 0, shipped: true), 9, true, 10));

// 3. Nobody can forget the tenant, because nobody has to think of it.
final class TenantCache
{
    /** @param ArrayObject<string, mixed> $store */
    public function __construct(private readonly ArrayObject $store, private readonly int $tenant) {}

    public function get(string $key): mixed
    {
        return $this->store["$this->tenant:$key"] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->store["$this->tenant:$key"] = $value;
    }
}
$store = new ArrayObject();
$a = new TenantCache($store, 100);
$b = new TenantCache($store, 200);
$a->set('dashboard', 'numbers of A');
assert($a->get('dashboard') === 'numbers of A' && $b->get('dashboard') === null);

// 4. The user_id comes from the request, so the attacker simply sends the right one.
//    It has to come from the session: if ($order->userId !== $_SESSION['user_id']) { 404 }

echo "All checks passed.\n";
