<?php

declare(strict_types=1);

namespace App\Room;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag]
interface RoomRule
{
    public function allows(Room $room, Wish $wish): bool;
}
