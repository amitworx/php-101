<?php

declare(strict_types=1);

/** A bucket with tokens: each call takes one, and they come back with time. */
final class TokenBucket
{
    private float $tokens;
    private float $last;

    /** @param Closure(): float $now */
    public function __construct(private readonly int $size, private readonly float $perSecond, private readonly Closure $now)
    {
        $this->tokens = $size;
        $this->last = $now();
    }

    /** How many seconds do I have to wait before the next call? */
    public function waitingTime(): float
    {
        $now = ($this->now)();
        $this->tokens = min($this->size, $this->tokens + ($now - $this->last) * $this->perSecond);
        $this->last = $now;
        $this->tokens -= 1;

        return max(0.0, -$this->tokens / $this->perSecond);
    }
}

$time = 0.0;
$bucket = new TokenBucket(size: 3, perSecond: 2, now: function () use (&$time): float {
    return $time;
});
for ($call = 1; $call <= 5; $call++) {
    echo "Call $call: wait ", $bucket->waitingTime(), " s\n";
}
$time = 10.0;
echo 'Later: wait ', $bucket->waitingTime(), " s\n";
