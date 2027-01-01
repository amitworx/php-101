<?php

// Output varies from run to run.
declare(strict_types=1);

final class Formatter
{
    /** @var array<string, string> */
    private array $cache = [];

    public function __construct(private readonly int $most = PHP_INT_MAX) {}

    public function format(string $text): string
    {
        if (count($this->cache) >= $this->most) {
            $this->cache = [];
        }

        return $this->cache[$text] ??= strtoupper($text) . str_repeat('.', 200);
    }
}

foreach (['without a limit' => new Formatter(), 'with a limit' => new Formatter(1000)] as $name => $formatter) {
    $before = memory_get_usage();
    echo "$name: ";
    for ($job = 1; $job <= 60_000; $job++) {
        $formatter->format("order $job");
        if ($job % 20_000 === 0) {
            printf('%5.1f MB ', (memory_get_usage() - $before) / 1024 / 1024);
        }
    }
    echo "\n";
}
