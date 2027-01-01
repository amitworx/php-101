<?php

declare(strict_types=1);

final readonly class Pages
{
    public int $count;
    public int $current;

    public function __construct(public int $total, int $wanted, public int $perPage = 20)
    {
        $this->count = max(1, (int) ceil($total / $perPage));
        $this->current = max(1, min($wanted, $this->count));
    }

    public function describe(): string
    {
        $first = $this->total === 0 ? 0 : ($this->current - 1) * $this->perPage + 1;
        $last = min($this->total, $this->current * $this->perPage);

        return "Page $this->current of $this->count, showing $first to $last of $this->total";
    }
}

echo new Pages(total: 47, wanted: 3)->describe(), "\n";
echo new Pages(total: 47, wanted: 99)->describe(), "\n";
echo new Pages(total: 0, wanted: 1)->describe(), "\n";
