<?php

declare(strict_types=1);

final class Stopwatch
{
    /** @var array<string, array{int, int}> calls and nanoseconds */
    private array $parts = [];

    /**
     * @template T
     * @param callable(): T $work
     * @return T
     */
    public function measure(string $part, callable $work): mixed
    {
        $start = hrtime(true);
        try {
            return $work();
        } finally {
            [$calls, $time] = $this->parts[$part] ?? [0, 0];
            $this->parts[$part] = [$calls + 1, $time + hrtime(true) - $start];
        }
    }

    public function report(): string
    {
        uasort($this->parts, fn (array $a, array $b): int => $b[1] <=> $a[1]);
        $lines = [];
        foreach ($this->parts as $part => [$calls, $time]) {
            $lines[] = sprintf('%-10s %4d calls %6.1f ms', $part, $calls, $time / 1e6);
        }

        return implode("\n", $lines) . "\n";
    }
}
