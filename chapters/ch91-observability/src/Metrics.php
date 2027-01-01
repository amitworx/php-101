<?php

declare(strict_types=1);

final class Metrics
{
    private const array LIMITS = [0.1, 0.5, 1.0, 5.0];

    /** @var array<string, int|float> */
    private array $values = [];

    /** @param array<string, string> $labels */
    public function count(string $name, array $labels = [], int|float $by = 1): void
    {
        ksort($labels);
        $text = implode(',', array_map(fn (string $k, string $v): string => "$k=\"" . addcslashes($v, "\\\"\n") . '"', array_keys($labels), $labels));
        $key = $name . ($text === '' ? '' : "{{$text}}");
        $this->values[$key] = ($this->values[$key] ?? 0) + $by;
    }

    public function duration(string $name, float $seconds): void
    {
        foreach (self::LIMITS as $limit) {
            $this->count("{$name}_bucket", ['le' => (string) $limit], $seconds <= $limit ? 1 : 0);
        }
        $this->count("{$name}_bucket", ['le' => '+Inf']);
        $this->count("{$name}_sum", by: $seconds);
        $this->count("{$name}_count");
    }

    public function page(): string
    {
        return implode("\n", array_map(fn (string $key, int|float $value): string => "$key $value", array_keys($this->values), $this->values)) . "\n";
    }
}
