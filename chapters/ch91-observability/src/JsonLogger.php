<?php

declare(strict_types=1);

use Psr\Log\AbstractLogger;

final class JsonLogger extends AbstractLogger
{
    private const array SECRET = ['password', 'token', 'card', 'authorization'];

    /**
     * @param resource $stream
     * @param array<string, scalar> $always goes into every line
     * @param Closure(): string $now
     */
    public function __construct(private $stream, private readonly array $always, private readonly Closure $now) {}

    /** @param array<string, mixed> $context */
    public function log($level, string|Stringable $message, array $context = []): void
    {
        $problem = $context['exception'] ?? null;
        unset($context['exception']);
        array_walk_recursive($context, function (mixed &$value, int|string $key): void {
            $value = in_array(strtolower((string) $key), self::SECRET, true) ? '***' : $value;
        });
        $line = ['time' => ($this->now)(), 'level' => $level, 'message' => (string) $message, ...$this->always, ...$context];
        if ($problem instanceof Throwable) {
            $line['exception'] = $problem::class . ': ' . $problem->getMessage() . ' (' . basename($problem->getFile()) . ":{$problem->getLine()})";
        }
        fwrite($this->stream, json_encode($line, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) . "\n");
    }
}
