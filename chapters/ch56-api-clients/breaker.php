<?php

declare(strict_types=1);

final class CircuitOpen extends RuntimeException {}

final class CircuitBreaker
{
    private int $failures = 0;
    private ?int $openedAt = null;

    /** @param Closure(): int $now */
    public function __construct(
        private readonly int $maxFailures,
        private readonly int $pause,
        private readonly Closure $now,
    ) {}

    public function call(callable $work): mixed
    {
        if ($this->openedAt !== null && ($this->now)() < $this->openedAt + $this->pause) {
            throw new CircuitOpen('Not even trying.');
        }
        try {
            $result = $work();
            $this->failures = 0;
            $this->openedAt = null;

            return $result;
        } catch (Throwable $problem) {
            if (++$this->failures >= $this->maxFailures) {
                $this->openedAt = ($this->now)();
            }
            throw $problem;
        }
    }
}

$time = 0;
$breaker = new CircuitBreaker(maxFailures: 2, pause: 30, now: function () use (&$time): int {
    return $time;
});
$serviceWorks = false;
$pay = function () use (&$serviceWorks): string {
    return $serviceWorks ? 'paid' : throw new RuntimeException('timeout');
};

foreach ([0, 1, 2, 3, 35, 36] as $time) {
    $serviceWorks = $time > 30;
    try {
        $result = $breaker->call($pay);
    } catch (RuntimeException $problem) {
        $result = $problem->getMessage();
    }
    echo str_pad("$time s:", 6), $result, "\n";
}
