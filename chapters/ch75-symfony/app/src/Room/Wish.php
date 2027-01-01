<?php

declare(strict_types=1);

namespace App\Room;

final readonly class Wish
{
    public function __construct(public int $people, public bool $needsScreen = false) {}
}
