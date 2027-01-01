<?php

declare(strict_types=1);

class OldPoint
{
    private int $x;
    private int $y;

    public function __construct(int $x = 0, int $y = 0)
    {
        $this->x = $x;
        $this->y = $y;
    }
}

class Point
{
    public function __construct(
        private int $x = 0,
        private int $y = 0,
    ) {}
}

print_r(new Point(3, 4));
