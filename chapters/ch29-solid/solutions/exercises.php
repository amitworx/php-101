<?php

declare(strict_types=1);

// 1. A new case, and no old code was touched.
interface Discount
{
    public function apply(int $total): int;
}
final readonly class ThirdFree implements Discount
{
    public function apply(int $total): int
    {
        return $total > 3000 ? $total - intdiv($total, 3) : $total;
    }
}
assert(new ThirdFree()->apply(6000) === 4000);
assert(new ThirdFree()->apply(3000) === 3000);

// 2. A store around another store.
interface OrderStore
{
    public function save(string $email, int $total): void;
}
final class MemoryStore implements OrderStore
{
    /** @var array<string, int> */
    public array $saved = [];

    public function save(string $email, int $total): void
    {
        $this->saved[$email] = $total;
    }
}
final class LoggingStore implements OrderStore
{
    /** @var list<string> */
    public array $log = [];

    public function __construct(private readonly OrderStore $inner) {}

    public function save(string $email, int $total): void
    {
        $this->inner->save($email, $total);
        $this->log[] = "saved order of $total";
    }
}
$memory = new MemoryStore();
$store = new LoggingStore($memory);
$store->save('asha@example.com', 500);
assert($memory->saved === ['asha@example.com' => 500]);
assert($store->log === ['saved order of 500']);

// 3. a) O: one class per country behind an interface. b) D: pass in a Clock, and freeze it.
// 4. For example PhotoUploadRules, PhotoResizer and PhotoPage.

echo "All checks passed.\n";
