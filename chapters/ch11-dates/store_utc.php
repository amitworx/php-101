<?php

declare(strict_types=1);

function toStorage(DateTimeImmutable $moment): string
{
    return $moment->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
}

function fromStorage(string $stored, string $zone): DateTimeImmutable
{
    return new DateTimeImmutable($stored, new DateTimeZone('UTC'))
        ->setTimezone(new DateTimeZone($zone));
}

$posted = new DateTimeImmutable('2027-06-01 08:15', new DateTimeZone('Asia/Kolkata'));
$stored = toStorage($posted);

echo "In the database: $stored\n";
echo 'Priya sees: ', fromStorage($stored, 'Asia/Kolkata')->format('j M, H:i'), "\n";
echo 'Tom sees: ', fromStorage($stored, 'Europe/London')->format('j M, H:i'), "\n";
