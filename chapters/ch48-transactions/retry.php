<?php

declare(strict_types=1);

/**
 * @template T
 * @param callable(): T $work
 * @return T
 */
function withRetry(callable $work, int $tries = 3, int $firstPauseMs = 20): mixed
{
    for ($try = 1; ; $try++) {
        try {
            return $work();
        } catch (PDOException $problem) {
            if ($try >= $tries || !in_array($problem->getCode(), ['40P01', '40001'], true)) {
                throw $problem;
            }
            $pause = $firstPauseMs * 2 ** ($try - 1);
            usleep(random_int($pause, 2 * $pause) * 1000);
        }
    }
}

// A stand-in for a transaction that fails twice.
$calls = 0;
$result = withRetry(function () use (&$calls): string {
    if (++$calls < 3) {
        $problem = new PDOException('deadlock detected');
        new ReflectionProperty(Exception::class, 'code')->setValue($problem, '40P01');
        throw $problem;
    }

    return 'saved';
});
echo "$result after $calls tries\n";
