<?php

declare(strict_types=1);

namespace Expenses;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class Expense
{
    public function __construct(
        public DateTimeImmutable $date,
        public Money $amount,
        public Category $category,
        public string $note,
    ) {
        if ($amount->paise === 0) {
            throw new InvalidArgumentException('An expense of nothing? Please check the amount.');
        }
        if (trim($note) === '') {
            throw new InvalidArgumentException('Please say what it was for.');
        }
    }

    public static function parseDate(string $text, string $format = 'Y-m-d'): DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat("!$format", $text);
        if ($date === false || $date->format($format) !== $text) {
            throw new InvalidArgumentException("\"$text\" is not a date.");
        }

        return $date;
    }
}
