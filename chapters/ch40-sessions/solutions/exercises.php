<?php

declare(strict_types=1);

// 2. The reference connects the object with the session array.
final class Basket
{
    /** @var array<string, int> */
    private array $items;

    public function __construct(?array &$storage)
    {
        $storage ??= [];
        $this->items = &$storage;
    }

    public function add(string $product, int $n = 1): void
    {
        $this->items[$product] = ($this->items[$product] ?? 0) + $n;
    }

    public function count(): int
    {
        return array_sum($this->items);
    }
}
$session = [];
new Basket($session['basket'])->add('lamp', 2);
new Basket($session['basket'])->add('pen');
assert($session['basket'] === ['lamp' => 2, 'pen' => 1]);
assert(new Basket($session['basket'])->count() === 3);

// 3. Reading it removes it, so it's shown only once.
function flash(array &$session, string $message): void
{
    $session['flash'] = $message;
}
function takeFlash(array &$session): ?string
{
    $message = $session['flash'] ?? null;
    unset($session['flash']);

    return $message;
}
flash($session, 'Saved!');
assert(takeFlash($session) === 'Saved!' && takeFlash($session) === null);

// 4. Two limits. One of them is enough to end it.
function isExpired(int $since, int $lastSeen, int $now, int $idle, int $max): bool
{
    return $now - $lastSeen > $idle || $now - $since > $max;
}
assert(!isExpired(0, 1000, 1500, 1800, 28800));
assert(isExpired(0, 1000, 3000, 1800, 28800));
assert(isExpired(0, 28800, 28900, 1800, 28800));

echo "All checks passed.\n";
