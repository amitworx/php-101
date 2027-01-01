<?php

declare(strict_types=1);

namespace Book\Tools;

/**
 * Finds and runs the book's listings, several at a time.
 *
 * A listing is a PHP file in chapters/ with a sibling .out file that holds its exact output.
 * Files in a solutions folder check themselves and end with "All checks passed."
 */
final class ListingRunner
{
    public const ROOT = __DIR__ . '/..';

    private const SERVICES = ['PostgreSQL' => 5491, 'Redis' => 6391];

    /** @return list<string> paths relative to chapters/ */
    public static function all(string $filter = ''): array
    {
        $found = [];
        foreach (['*.out', 'solutions/*.php'] as $pattern) {
            foreach (glob(self::ROOT . "/chapters/*/$pattern") ?: [] as $file) {
                $path = str_replace([self::ROOT . '/chapters/', '.out'], ['', '.php'], $file);
                if ($filter === '' || str_contains($path, $filter)) {
                    $found[] = $path;
                }
            }
        }
        sort($found);

        return $found;
    }

    /** Why this listing can't run here, or null when it can. */
    public static function skipReason(string $path): ?string
    {
        static $up = [];
        $head = self::head($path);
        if (preg_match('~^// Needs PHP (\d+\.\d+)~m', $head, $m) && version_compare(PHP_VERSION, $m[1], '<')) {
            return "needs PHP $m[1]";
        }
        if (preg_match('~^// Needs (PostgreSQL|Redis)~m', $head, $m)) {
            $up[$m[1]] ??= is_resource(@fsockopen('127.0.0.1', self::SERVICES[$m[1]], timeout: 1));
            if (!$up[$m[1]]) {
                return "needs $m[1]: run docker compose up -d --wait";
            }
        }

        return null;
    }

    public static function varies(string $path): bool
    {
        return str_contains(self::head($path), '// Output varies');
    }

    /**
     * @param list<string> $paths
     * @return array<string, array{output: string, exit: int}>
     */
    public static function run(array $paths, int $atOnce = 8): array
    {
        $queue = $paths;
        $running = $results = [];
        while ($queue !== [] || $running !== []) {
            while ($queue !== [] && count($running) < $atOnce) {
                $path = array_shift($queue);
                $running[$path] = self::start($path);
            }
            foreach ($running as $path => $job) {
                $status = proc_get_status($job['process']);
                if ($status['running'] && time() - $job['since'] > 90) {
                    proc_terminate($job['process']);
                }
                if (!$status['running']) {
                    proc_close($job['process']);
                    $text = (string) file_get_contents($job['file']);
                    unlink($job['file']);
                    $results[$path] = ['output' => self::tidy($text, $path), 'exit' => $status['exitcode']];
                    unset($running[$path]);
                }
            }
            usleep(5_000);
        }

        return $results;
    }

    /** @return array{process: resource, file: string, since: int} */
    private static function start(string $path): array
    {
        $file = (string) tempnam(sys_get_temp_dir(), 'php101');
        $settings = ['error_reporting=-1', 'display_errors=1', 'log_errors=0', 'html_errors=0', 'zend.assertions=1',
            'date.timezone=UTC', 'memory_limit=256M', 'opcache.enable_cli=0', 'zend.exception_ignore_args=1',
            'output_buffering=0'];
        $command = [PHP_BINARY];
        foreach ($settings as $setting) {
            array_push($command, '-d', $setting);
        }
        $command[] = basename($path);
        $nothing = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $process = proc_open($command, [['file', $nothing, 'r'], ['file', $file, 'w'], ['redirect', 1]],
            $pipes, dirname(self::ROOT . "/chapters/$path"));
        if ($process === false) {
            throw new \RuntimeException("Could not start $path");
        }

        return ['process' => $process, 'file' => $file, 'since' => time()];
    }

    private static function head(string $path): string
    {
        return (string) file_get_contents(self::ROOT . "/chapters/$path", length: 600);
    }

    /** Full folder names differ on every computer, so they are removed from warnings. */
    private static function tidy(string $text, string $path): string
    {
        $folder = (string) realpath(dirname(self::ROOT . "/chapters/$path"));
        $text = str_replace(["\r\n", $folder . DIRECTORY_SEPARATOR], ["\n", ''], $text);

        return ltrim(rtrim($text), "\n") . "\n";
    }
}
