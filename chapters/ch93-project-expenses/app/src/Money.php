<?php

declare(strict_types=1);

namespace Expenses;

use InvalidArgumentException;

/** An amount in paise. 100 paise are one rupee. */
final readonly class Money
{
    public function __construct(public int $paise) {}

    public static function parse(string $text): self
    {
        if (preg_match('/^(\d{1,9})(?:\.(\d{1,2}))?$/D', str_replace(',', '', trim($text)), $m) !== 1) {
            throw new InvalidArgumentException("\"$text\" is not an amount. Write it like 249.50.");
        }

        return new self((int) $m[1] * 100 + (int) str_pad($m[2] ?? '', 2, '0'));
    }

    public function plus(self $other): self
    {
        return new self($this->paise + $other->paise);
    }

    public function __toString(): string
    {
        return number_format($this->paise / 100, 2);
    }
}
