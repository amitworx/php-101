<?php

declare(strict_types=1);

require __DIR__ . '/src/PoliteWorker.php';

echo new PoliteWorker(mostJobs: 3)->run(fn (): bool => true), "\n";

$worker = new PoliteWorker();
$count = 0;
echo $worker->run(function () use ($worker, &$count): bool {
    if (++$count === 2) {
        $worker->stop(); // as if the signal had come during the second job
    }

    return true;
}), "\n";

$hoard = [];
echo new PoliteWorker(mostMegabytes: 20)->run(function () use (&$hoard): bool {
    $hoard[] = str_repeat('x', 1024 * 1024);

    return true;
}), "\n";
