<?php

declare(strict_types=1);

final class Tracer
{
    /** @var list<array{depth: int, name: string, start: int, time: int}> */
    private array $spans = [];
    private int $depth = 0;

    /** @param Closure(): int $clock milliseconds */
    public function __construct(private readonly Closure $clock) {}

    public function span(string $name, callable $work): mixed
    {
        $index = count($this->spans);
        $this->spans[] = ['depth' => $this->depth++, 'name' => $name, 'start' => ($this->clock)(), 'time' => 0];
        try {
            return $work();
        } finally {
            $this->depth--;
            $this->spans[$index]['time'] = ($this->clock)() - $this->spans[$index]['start'];
        }
    }

    public function draw(int $perSign = 50): string
    {
        $text = '';
        foreach ($this->spans as $span) {
            $text .= sprintf("%-22s %s%s %d ms\n", str_repeat('  ', $span['depth']) . $span['name'],
                str_repeat(' ', intdiv($span['start'], $perSign)), str_repeat('#', max(1, intdiv($span['time'], $perSign))), $span['time']);
        }

        return $text;
    }
}

$now = 0;
$wait = function (int $milliseconds) use (&$now): void { $now += $milliseconds; }; // pretend that time passes
$tracer = new Tracer(function () use (&$now): int { return $now; });

$tracer->span('POST /orders', function () use ($tracer, $wait): void {
    $tracer->span('load basket', fn () => $wait(50));
    $tracer->span('pay', function () use ($tracer, $wait): void {
        $wait(20);
        $tracer->span('HTTP bank', fn () => $wait(900));
    });
    $tracer->span('save order', fn () => $wait(80));
});
echo $tracer->draw();
