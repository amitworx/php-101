<?php

declare(strict_types=1);

namespace App\Booking;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_CLASS)]
final class RoomIsFree extends Constraint
{
    public string $message = 'This room is already taken at that time.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
