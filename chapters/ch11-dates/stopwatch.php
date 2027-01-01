<?php

// Output varies.
declare(strict_types=1);

$start = hrtime(true);

$sum = 0;
for ($i = 0; $i < 1_000_000; $i++) {
    $sum += $i;
}

$milliseconds = (hrtime(true) - $start) / 1_000_000;
echo 'That took ', round($milliseconds, 1), " ms\n";
