<?php

declare(strict_types=1);

/** As many as fit into the memory */
function mostWorkers(int $freeMegabytes, int $megabytesPerWorker): int
{
    return intdiv($freeMegabytes, $megabytesPerWorker);
}

/** Little's law: busy workers = requests per second x seconds per request */
function neededWorkers(float $requestsPerSecond, float $secondsPerRequest, float $reserve = 1.3): int
{
    return (int) ceil($requestsPerSecond * $secondsPerRequest * $reserve);
}

echo 'They fit: ', mostWorkers(freeMegabytes: 6000, megabytesPerWorker: 60), "\n";
echo 'Needed on a normal day: ', neededWorkers(100, 0.2), "\n";
echo 'Needed when the database is slow: ', neededWorkers(100, 1.5), "\n";
