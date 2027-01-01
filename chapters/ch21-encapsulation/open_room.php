<?php

declare(strict_types=1);

final class OpenRoom
{
    public int $beds = 2;
    public int $guests = 0;
}

$room = new OpenRoom();
$room->guests = 7;
$room->guests -= 10;

echo "Guests in the room: $room->guests\n";
