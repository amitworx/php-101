<?php

declare(strict_types=1);

final readonly class TraceContext
{
    private function __construct(public string $traceId, public string $spanId) {}

    /** Continues the trail from outside, or begins a new one. */
    public static function fromHeader(?string $traceparent, Random\Randomizer $random): self
    {
        $known = preg_match('/^00-([0-9a-f]{32})-[0-9a-f]{16}-[0-9a-f]{2}$/D', $traceparent ?? '', $m) === 1;

        return new self($known ? $m[1] : bin2hex($random->getBytes(16)), bin2hex($random->getBytes(8)));
    }

    public function header(): string
    {
        return "00-$this->traceId-$this->spanId-01";
    }
}

/** @param callable(string): void $next */
function service(string $name, ?string $header, Random\Randomizer $random, ?callable $next = null): void
{
    $trace = TraceContext::fromHeader($header, $random);
    echo json_encode(['service' => $name, 'trace' => substr($trace->traceId, 0, 8) . '...', 'span' => $trace->spanId]), "\n";
    $next !== null && $next($trace->header());
}

$random = new Random\Randomizer(new Random\Engine\Xoshiro256StarStar(7)); // fixed, so that the book shows the same numbers
service('shop', null, $random, fn (string $header) =>
    service('billing', $header, $random, fn (string $header) =>
        service('mail', $header, $random)));
