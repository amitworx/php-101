<?php

declare(strict_types=1);

$call = new DateTimeImmutable('2027-01-20 09:00', new DateTimeZone('Europe/London'));

foreach (['Asia/Kolkata', 'America/New_York', 'Asia/Tokyo'] as $zone) {
    $local = $call->setTimezone(new DateTimeZone($zone));
    echo str_pad($zone, 18), $local->format('D H:i P'), "\n";
}

$sameMoment = new DateTimeImmutable('2027-01-20 14:30', new DateTimeZone('Asia/Kolkata'));
var_dump($call == $sameMoment);
