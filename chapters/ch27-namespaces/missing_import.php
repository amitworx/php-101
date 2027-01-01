<?php

declare(strict_types=1);

namespace Shop\Orders;

try {
    $now = new DateTimeImmutable();
} catch (\Error $problem) {
    echo $problem->getMessage(), "\n";
}

$now = new \DateTimeImmutable('2027-01-15');
echo $now->format('Y'), ' ', strlen('works'), "\n";
