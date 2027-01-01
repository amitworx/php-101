<?php

declare(strict_types=1);

// 1. a) Event  b) Command  c) Event  d) Command

// 2. One possible answer: Pupils (the basis), Lessons (timetable and marks), Lunch, Fees.
//    Lessons and Lunch ask Pupils only for a name and a class, by ID. Lunch sends "LunchOrdered", and Fees
//    listens. Marks are sensitive, so Lunch and Fees get no door to them at all.

// 3. Four in a row. With two in the queue, only the other two have to be there at this moment.
function hoursDown(float $availability, int $services): float
{
    return round((1 - $availability ** $services) * 730, 1);
}
assert(hoursDown(0.995, 4) === 14.5 && hoursDown(0.995, 2) === 7.3);

// 4. Translate old versions into the new one right at the entrance. Then the rest knows only one format.
/**
 * @param array<string, mixed> $event
 * @return array{order: int, total_paise: int}
 */
function readOrderPlaced(array $event): array
{
    return match ($event['version'] ?? 1) {
        1 => ['order' => $event['order'], 'total_paise' => $event['total'] * 100],
        2 => ['order' => $event['order'], 'total_paise' => $event['total_paise']],
        default => throw new DomainException('This version is from the future.'),
    };
}
assert(readOrderPlaced(['order' => 1, 'total' => 799]) === readOrderPlaced(['version' => 2, 'order' => 1, 'total_paise' => 79900]));

echo "All checks passed.\n";
