<?php

declare(strict_types=1);

$party = new DateTimeImmutable('2027-03-12 19:30');

echo $party->format('Y-m-d H:i'), "\n";
echo $party->format('l, j F Y'), "\n";

$dayAfter = $party->modify('+1 day');
echo $dayAfter->format('l'), "\n";
echo $party->format('l'), "\n";
