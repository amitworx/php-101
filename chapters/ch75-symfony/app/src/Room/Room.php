<?php

declare(strict_types=1);

namespace App\Room;

final readonly class Room
{
    public function __construct(
        public string $slug,
        public string $name,
        public int $seats,
        public bool $hasScreen,
    ) {}
}
