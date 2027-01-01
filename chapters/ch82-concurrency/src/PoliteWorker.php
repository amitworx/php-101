<?php

declare(strict_types=1);

final class PoliteWorker
{
    private bool $stopping = false;

    public function __construct(
        private readonly int $mostJobs = 1000,
        private readonly int $mostMegabytes = 128,
    ) {}

    /** @param callable(): bool $workOnce returns false when there is nothing to do */
    public function run(callable $workOnce): string
    {
        if (function_exists('pcntl_signal')) { // not available on Windows
            pcntl_async_signals(true);
            pcntl_signal(SIGTERM, $this->stop(...));
            pcntl_signal(SIGINT, $this->stop(...));
        }
        for ($jobs = 0; !$this->stopping; ) {
            if ($workOnce()) {
                $jobs++;
            } else {
                usleep(200_000);
            }
            if ($jobs >= $this->mostJobs) {
                return "enough after $jobs jobs";
            }
            if (memory_get_usage() > $this->mostMegabytes * 1024 * 1024) {
                return 'too much memory';
            }
        }

        return "asked to stop after $jobs jobs";
    }

    public function stop(): void
    {
        $this->stopping = true;
    }
}
