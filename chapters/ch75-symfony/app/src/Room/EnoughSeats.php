<?php

declare(strict_types=1);

namespace App\Room;

final readonly class EnoughSeats implements RoomRule
{
    public function allows(Room $room, Wish $wish): bool
    {
        return $room->seats >= $wish->people;
    }
}
