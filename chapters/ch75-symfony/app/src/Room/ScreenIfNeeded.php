<?php

declare(strict_types=1);

namespace App\Room;

final readonly class ScreenIfNeeded implements RoomRule
{
    public function allows(Room $room, Wish $wish): bool
    {
        return $room->hasScreen || !$wish->needsScreen;
    }
}
