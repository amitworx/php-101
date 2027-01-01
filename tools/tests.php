<?php

declare(strict_types=1);

/**
 * Runs PHPUnit for a folder or a file and prints its report,
 * without the lines that differ from run to run.
 */
function runTests(string $path, string ...$options): void
{
    $command = [PHP_BINARY, __DIR__ . '/../vendor/bin/phpunit', '--no-configuration', '--do-not-record-test-run-history',
        '--colors=never', '--testdox', ...$options, $path];
    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, dirname(__DIR__));
    $report = str_replace("\r", '', (string) stream_get_contents($pipes[1]));
    proc_close($process);

    $report = (string) preg_replace('/^(PHPUnit \d.*|Runtime:.*|Time: .*|\.*[.FESWRDNI]+ +\d+ \/ \d+ \(.*\))\n\n?/m', '', $report);
    $report = (string) preg_replace_callback('~\bchapters\\\\\S+~', fn (array $m): string => strtr($m[0], '\\', '/'),
        str_replace(dirname(__DIR__) . DIRECTORY_SEPARATOR, '', $report));
    echo trim($report), "\n";
}
