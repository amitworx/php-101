<?php

declare(strict_types=1);

$today = new DateTimeImmutable('2027-01-15');
$party = new DateTimeImmutable('2027-03-12');

$gap = $today->diff($party);
echo $gap->days, " days\n";
echo $gap->format('%m months and %d days'), "\n";

$loan = new DateInterval('P14D');
echo 'Return the book on ', $today->add($loan)->format('j F'), "\n";

var_dump($today < $party);
