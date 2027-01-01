<?php

declare(strict_types=1);

// 1. A Friday.
assert(new DateTimeImmutable('1947-08-15')->format('l') === 'Friday');

// 2. 365, because 2028 is a leap year, and the first day isn't counted.
$first = new DateTimeImmutable('2028-01-01');
assert($first->diff(new DateTimeImmutable('2028-12-31'))->days === 365);

// 3. 6 is Saturday and 7 is Sunday.
function isWeekend(DateTimeImmutable $day): bool
{
    return (int) $day->format('N') >= 6;
}
assert(isWeekend(new DateTimeImmutable('2027-01-16')));
assert(!isWeekend(new DateTimeImmutable('2027-01-15')));

// 4. New York is 9.5 hours behind India in summer.
$webinar = new DateTimeImmutable('2027-07-10 18:00', new DateTimeZone('Asia/Kolkata'));
$there = $webinar->setTimezone(new DateTimeZone('America/New_York'));
assert($there->format('H:i') === '08:30');

// 5. diff knows whether the birthday has passed this year.
function age(DateTimeImmutable $born, DateTimeImmutable $today): int
{
    return $born->diff($today)->y;
}
$born = new DateTimeImmutable('2000-06-15');
assert(age($born, new DateTimeImmutable('2027-06-14')) === 26);
assert(age($born, new DateTimeImmutable('2027-06-15')) === 27);

echo "All checks passed.\n";
