<?php

declare(strict_types=1);

$samosas = 50;
$perBox = 8;

echo 'Exact: ', $samosas / $perBox, "\n";
echo 'Full boxes: ', intdiv($samosas, $perBox), "\n";
echo 'Left over: ', $samosas % $perBox, "\n";
echo 'Two to the power of ten: ', 2 ** 10, "\n";
echo 'Rounded: ', round(6.25, 1), ' up: ', ceil(6.25), ' down: ', floor(6.25), "\n";
