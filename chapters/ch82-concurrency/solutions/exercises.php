<?php

declare(strict_types=1);

// 1. a) Yes, very much  b) No, that's calculating. Use several workers  c) No, PDO blocks. amphp/postgres could
//    d) Yes. That's exactly what event loops were made for

// 2. What resume() sends in comes out of suspend().
$counter = new Fiber(function (): string {
    for ($n = 1; ; $n++) {
        if (Fiber::suspend($n) === 'stop') {
            return "stopped at $n";
        }
    }
});
assert([$counter->start(), $counter->resume(), $counter->resume()] === [1, 2, 3]);
$counter->resume('stop');
assert($counter->isTerminated() && $counter->getReturn() === 'stopped at 3');

// 3. Two. $user keeps the FIRST user for ever, because of ??=. And $cache is shared by all users, although
//    the price depends on the user, and it never becomes smaller. Better: no properties, and the user in the key.

// 4. Compare each measurement with the one before it.
final class MemoryWatch
{
    /** @var list<int> */
    private array $last = [];

    public function record(int $bytes): bool
    {
        $this->last = array_slice([...$this->last, $bytes], -6);
        if (count($this->last) < 6) {
            return false;
        }
        for ($i = 1; $i < 6; $i++) {
            if ($this->last[$i] <= $this->last[$i - 1]) {
                return false;
            }
        }

        return true;
    }
}
$watch = new MemoryWatch();
assert(array_map($watch->record(...), [10, 11, 12, 13, 14, 15, 15]) === [false, false, false, false, false, true, false]);

echo "All checks passed.\n";
