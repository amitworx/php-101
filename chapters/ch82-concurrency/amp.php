<?php

// Output varies from run to run.
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Amp\TimeoutCancellation;
use function Amp\async;
use function Amp\delay;
use function Amp\Future\await;

function fetch(string $service, float $seconds): string
{
    delay($seconds); // stands for a real request with amphp/http-client

    return "$service: fine";
}

delay(0.01); // the first call loads the event loop, and we don't want to measure that
$start = microtime(true);
$answers = await([
    'weather' => async(fetch(...), 'weather', 0.2),
    'prices' => async(fetch(...), 'prices', 0.1),
]);
ksort($answers);
echo implode("\n", $answers), "\n";
printf("%.1f seconds\n", microtime(true) - $start);

try {
    await([async(fetch(...), 'slow service', 5)], new TimeoutCancellation(0.1));
} catch (Amp\CancelledException) {
    echo "We didn't want to wait that long\n";
}
