<?php

declare(strict_types=1);

function feelsLike(int $celsius): string
{
    return match (true) {
        $celsius < 10 => 'cold',
        $celsius < 25 => 'pleasant',
        $celsius < 35 => 'hot',
        default => 'an oven',
    };
}

echo feelsLike(18), ', ', feelsLike(41), "\n";
