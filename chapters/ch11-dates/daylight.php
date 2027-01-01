<?php

declare(strict_types=1);

$london = new DateTimeZone('Europe/London');
$saturday = new DateTimeImmutable('2027-03-27 12:00', $london);

echo $saturday->format('D H:i P'), "\n";
echo $saturday->modify('+1 day')->format('D H:i P'), "\n";
echo $saturday->add(new DateInterval('PT24H'))->format('D H:i P'), "\n";

$night = new DateTimeImmutable('2027-03-28 01:30', $london);
echo $night->format('H:i P'), "\n";
