<?php

declare(strict_types=1);

namespace App\Message;

final readonly class BookingMade
{
    public function __construct(public int $bookingId) {}
}
