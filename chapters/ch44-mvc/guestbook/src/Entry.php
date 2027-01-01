<?php

declare(strict_types=1);

namespace GuestBook;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class Entry
{
    public function __construct(
        public string $name,
        public string $text,
        public DateTimeImmutable $writtenAt,
    ) {
        if ($name === '' || mb_strlen($name) > 50) {
            throw new InvalidArgumentException('The name needs 1 to 50 characters.');
        }
        if ($text === '' || mb_strlen($text) > 500) {
            throw new InvalidArgumentException('The message needs 1 to 500 characters.');
        }
    }
}
