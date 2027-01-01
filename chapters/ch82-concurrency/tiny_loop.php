<?php

// Output varies from run to run.
declare(strict_types=1);

final class TinyLoop
{
    /** @var list<array{float, Fiber<mixed, mixed, mixed, mixed>}> */
    private array $sleeping = [];

    public function add(Closure $task): void
    {
        $this->sleeping[] = [0.0, new Fiber($task)];
    }

    public function run(): void
    {
        while ($this->sleeping !== []) {
            usort($this->sleeping, fn (array $a, array $b): int => $a[0] <=> $b[0]);
            [$wakeAt, $fiber] = array_shift($this->sleeping);
            usleep((int) max(0, ($wakeAt - microtime(true)) * 1_000_000));
            $seconds = $fiber->isStarted() ? $fiber->resume() : $fiber->start();
            if (!$fiber->isTerminated()) {
                $this->sleeping[] = [microtime(true) + $seconds, $fiber];
            }
        }
    }
}

function pause(float $seconds): void
{
    Fiber::suspend($seconds);
}

$start = microtime(true);
$loop = new TinyLoop();
foreach (['weather' => 0.2, 'prices' => 0.1, 'news' => 0.15] as $service => $seconds) {
    $loop->add(function () use ($service, $seconds): void {
        pause($seconds); // here, we'd wait for the network
        echo "$service has answered\n";
    });
}
$loop->run();
printf("All together: %.2f seconds\n", microtime(true) - $start);
