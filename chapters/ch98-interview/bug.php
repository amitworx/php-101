<?php

declare(strict_types=1);

/** The average of all ratings that were given. Zero stars are allowed. */
function average(array $ratings): float
{
    $sum = 0;
    $count = 0;
    foreach ($ratings as $rating) {
        if (empty($rating)) {
            continue;
        }
        $sum += $rating;
        $count++;
    }

    return round($sum / $count, 1);
}

echo 'Ratings 5, null, 4: ', average([5, null, 4]), "\n";
echo 'Ratings 5, 0, 4: ', average([5, 0, 4]), " (expected: 3)\n";
try {
    average([]);
} catch (DivisionByZeroError $problem) {
    echo 'No ratings: ', $problem->getMessage(), "\n";
}
