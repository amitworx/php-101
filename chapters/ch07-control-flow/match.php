<?php

declare(strict_types=1);

$day = 'Sunday';

$hours = match ($day) {
    'Saturday' => '10 to 14',
    'Sunday', 'Monday' => 'closed',
    default => '9 to 18',
};

echo "$day: $hours\n";
