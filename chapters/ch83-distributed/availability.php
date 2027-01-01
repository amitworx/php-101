<?php

declare(strict_types=1);

foreach ([1, 3, 10, 30] as $services) {
    $together = 0.999 ** $services;
    printf("%2d services in a row: %.2f %% available, down for %4.1f hours a month\n", $services, $together * 100, (1 - $together) * 730);
}
