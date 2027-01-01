<?php

declare(strict_types=1);

namespace Cinema;

use DomainException;

final readonly class Seat
{
    public function __construct(public string $row, public int $number)
    {
        if (preg_match('/^[A-H]$/D', $row) !== 1 || $number < 1 || $number > 12) {
            throw new DomainException("There is no seat $row$number.");
        }
    }

    public static function parse(string $text): self
    {
        return new self(substr($text, 0, 1), (int) substr($text, 1));
    }

    public function name(): string
    {
        return $this->row . $this->number;
    }
}

final readonly class Visitor
{
    public function __construct(public string $id)
    {
        if ($id === '') {
            throw new DomainException('A visitor needs an ID.');
        }
    }
}
