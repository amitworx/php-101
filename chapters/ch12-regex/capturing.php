<?php

declare(strict_types=1);

$line = '2027-01-15 09:42 ERROR Payment failed for order 3391';
$pattern = '/^(?<date>[\d-]+) (?<time>[\d:]+) (?<level>[A-Z]+) (?<message>.+)$/';

if (preg_match($pattern, $line, $match) === 1) {
    echo "On {$match['date']} at {$match['time']}\n";
    echo "{$match['level']}: {$match['message']}\n";
}
