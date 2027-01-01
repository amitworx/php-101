<?php

// Output varies from run to run.
declare(strict_types=1);

$megabytes = fn (): string => number_format(memory_get_usage() / 1024 / 1024, 1) . ' MB';

$a = range(1, 500_000);
echo 'One array:          ', $megabytes(), "\n";
$b = $a;
echo 'After $b = $a:      ', $megabytes(), "\n";
$b[] = 1;
echo 'After changing $b:  ', $megabytes(), "\n";
unset($b);
echo 'After unset($b):    ', $megabytes(), "\n";
