<?php

declare(strict_types=1);

function log_line(string $text): void
{
    echo "log: $text\n";
}

function fail(string $reason): never
{
    throw new RuntimeException($reason);
}

function half(int $number): int
{
    if ($number % 2 === 0) {
        return intdiv($number, 2);
    }
    fail("$number isn't even.");
}

log_line('starting');
echo half(10), "\n";
try {
    half(7);
} catch (RuntimeException $problem) {
    log_line($problem->getMessage());
}
