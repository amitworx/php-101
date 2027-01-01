<?php

declare(strict_types=1);

const FREE_MINUTES = 30;
const PRICE_PER_HOUR = 40;
const MOST_PER_DAY = 300;
const MINUTES_PER_DAY = 24 * 60;

function parkingFee(int $minutes): int
{
    if ($minutes < 0) {
        throw new InvalidArgumentException('Nobody can park for less than nothing.');
    }
    if ($minutes <= FREE_MINUTES) {
        return 0;
    }
    $days = intdiv($minutes, MINUTES_PER_DAY);
    $rest = (int) ceil(($minutes % MINUTES_PER_DAY) / 60) * PRICE_PER_HOUR;

    return $days * MOST_PER_DAY + min($rest, MOST_PER_DAY);
}
