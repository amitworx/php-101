<?php

declare(strict_types=1);

$day = new DateTimeImmutable('2027-01-15');

foreach (['tomorrow', 'next friday', 'first day of next month', 'last day of february', '-2 weeks'] as $words) {
    echo str_pad($words, 24), $day->modify($words)->format('D Y-m-d'), "\n";
}
