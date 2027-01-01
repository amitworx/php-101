<?php

declare(strict_types=1);

/** The same user always gets the same answer, as long as the percentage doesn't shrink. */
function isEnabled(string $feature, int $userId, int $percent): bool
{
    return crc32("$feature:$userId") % 100 < $percent;
}

foreach ([0, 5, 25, 100] as $percent) {
    $users = array_filter(range(1, 10_000), fn (int $id): bool => isEnabled('new-checkout', $id, $percent));
    echo str_pad("$percent %", 6), count($users), " of 10000 users\n";
}
$at5 = array_filter(range(1, 1000), fn (int $id): bool => isEnabled('new-checkout', $id, 5));
$at25 = array_filter(range(1, 1000), fn (int $id): bool => isEnabled('new-checkout', $id, 25));
echo 'Lost their feature on the way from 5 to 25: ', count(array_diff($at5, $at25)), "\n";
