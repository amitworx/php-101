<?php

declare(strict_types=1);

interface Clock
{
    public function now(): DateTimeImmutable;
}

function isOpen(Clock $clock): bool
{
    $hour = (int) $clock->now()->format('G');

    return $hour >= 9 && $hour < 18;
}

$threeAtNight = new class implements Clock {
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2027-01-15 03:00');
    }
};

var_dump(isOpen($threeAtNight));
