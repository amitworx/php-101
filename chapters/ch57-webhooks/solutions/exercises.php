<?php

declare(strict_types=1);

require __DIR__ . '/../src/Signature.php';

// 1. a) 400 or 401  b) 200 or 204  c) 500 or 503, so they try again  d) 200 or 204

// 2. First sign with the old one, and then check with both.
$old = new Signature(['old-secret']);
$both = new Signature(['new-secret', 'old-secret']);
$both->verify('{}', $old->header('{}', 1000), 1000);
$both->verify('{}', $both->header('{}', 1000), 1000);
try {
    $old->verify('{}', $both->header('{}', 1000), 1000);
    assert(false);
} catch (BadSignature $problem) {
    assert($problem->getMessage() === 'The signature is wrong.');
}

// 3. Each pause begins when the last try failed.
/**
 * @param list<int> $pauses
 * @return list<int>
 */
function nextTries(int $start, array $pauses): array
{
    $times = [$start];
    foreach ($pauses as $pause) {
        $times[] = $start += $pause;
    }

    return $times;
}
assert(nextTries(100, [60, 300]) === [100, 160, 460]);

// 4. A small table of handlers.
final class EventRouter
{
    /** @var array<string, callable> */
    private array $handlers = [];

    public function on(string $type, callable $handler): self
    {
        $this->handlers[$type] = $handler;

        return $this;
    }

    /** @param array<string, mixed> $event */
    public function dispatch(array $event): bool
    {
        $handler = $this->handlers[$event['type'] ?? ''] ?? null;
        if ($handler === null) {
            return false;
        }
        $handler($event);

        return true;
    }
}
$seen = [];
$router = new EventRouter()->on('order.shipped', function (array $event) use (&$seen): void {
    $seen[] = $event['id'];
});
assert($router->dispatch(['id' => 'e1', 'type' => 'order.shipped']) && $seen === ['e1']);
assert(!$router->dispatch(['id' => 'e2', 'type' => 'moon.landed']) && !$router->dispatch([]));

echo "All checks passed.\n";
