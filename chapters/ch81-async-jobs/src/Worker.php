<?php

declare(strict_types=1);

final class Worker
{
    /** @param array<string, callable(array<string, mixed>): void> $handlers */
    public function __construct(private readonly Queue $queue, private readonly array $handlers) {}

    /** Works until nothing is due any more. A real worker then waits a second and asks again. */
    public function runDue(DateTimeImmutable $now): void
    {
        while (($job = $this->queue->take($now)) !== null) {
            $label = $now->format('H:i:s') . " $job->type, attempt $job->attempts:";
            try {
                $handler = $this->handlers[$job->type] ?? throw new LogicException("Nobody handles $job->type.");
                $handler($job->data);
                $this->queue->done($job);
                echo "$label done\n";
            } catch (Throwable $problem) {
                echo "$label {$problem->getMessage()} -> ", $this->queue->failed($job, $problem, $now), "\n";
            }
        }
    }
}
