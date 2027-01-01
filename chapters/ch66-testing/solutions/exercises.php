<?php

declare(strict_types=1);

// 1. The day before the birthday, the birthday itself, the day after, born on 29 February,
//    born today, and a birthday in the future (an error).

// 2. diff() knows about leap years.
function age(DateTimeImmutable $birthday, DateTimeImmutable $today): int
{
    if ($birthday > $today) {
        throw new InvalidArgumentException('Not born yet.');
    }

    return $birthday->diff($today)->y;
}
$day = fn (string $date): DateTimeImmutable => new DateTimeImmutable($date);
assert(age($day('2000-06-15'), $day('2027-06-14')) === 26);
assert(age($day('2000-06-15'), $day('2027-06-15')) === 27);
assert(age($day('2000-02-29'), $day('2027-02-28')) === 26);
assert(age($day('2000-02-29'), $day('2027-03-01')) === 27);
assert(age($day('2027-01-15'), $day('2027-01-15')) === 0);
try {
    age($day('2028-01-01'), $day('2027-01-15'));
    assert(false);
} catch (InvalidArgumentException) {
}

// 3. The time comes in from outside.
function isOpen(DateTimeImmutable $now): bool
{
    $hour = (int) $now->format('G');

    return $hour >= 9 && $hour < 18;
}
assert(!isOpen($day('2027-01-15 08:59')) && isOpen($day('2027-01-15 09:00')));
assert(isOpen($day('2027-01-15 17:59')) && !isOpen($day('2027-01-15 18:00')));

// 4. Keep the ten most important paths as browser tests: search, buy, log in. For the rest, ask what
//    each one really checks, and check that with a functional or a unit test. Move step by step.

echo "All checks passed.\n";
