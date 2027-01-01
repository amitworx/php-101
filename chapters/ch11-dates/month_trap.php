<?php

declare(strict_types=1);

$start = new DateTimeImmutable('2027-01-31');

echo $start->modify('+1 month')->format('j F'), "\n";
echo $start->modify('last day of next month')->format('j F'), "\n";
