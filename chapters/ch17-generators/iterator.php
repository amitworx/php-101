<?php

declare(strict_types=1);

/** @implements Iterator<int, string> */
final class Countdown implements Iterator
{
    private int $now;

    public function __construct(private readonly int $from)
    {
        $this->now = $from;
    }

    public function rewind(): void { $this->now = $this->from; }

    public function valid(): bool { return $this->now >= 0; }

    public function current(): string { return $this->now === 0 ? 'Go!' : (string) $this->now; }

    public function key(): int { return $this->from - $this->now; }

    public function next(): void { $this->now--; }
}

$countdown = new Countdown(3);
echo implode(' ', iterator_to_array($countdown)), "\n";
echo implode(' ', iterator_to_array($countdown)), "\n";
