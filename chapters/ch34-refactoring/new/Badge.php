<?php

class Badge
{
    private readonly string $name;
    private readonly string $color;

    public function __construct(string $name, ?string $color = null)
    {
        $this->name = $name;
        $this->color = $color ?? 'grey';
    }

    public function text(): string
    {
        if (str_starts_with($this->name, 'VIP')) {
            return 'Very important: ' . $this->name;
        }

        return $this->name . ' (' . $this->color . ')';
    }
}
