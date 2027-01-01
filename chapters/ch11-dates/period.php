<?php

declare(strict_types=1);

$classes = new DatePeriod(
    new DateTimeImmutable('2027-02-01'),
    new DateInterval('P1W'),
    new DateTimeImmutable('2027-03-01'),
);

foreach ($classes as $number => $day) {
    echo 'Class ', $number + 1, ': ', $day->format('D j M'), "\n";
}
