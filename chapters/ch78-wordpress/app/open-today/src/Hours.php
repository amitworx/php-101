<?php

declare(strict_types=1);

namespace OpenToday;

use DateTimeImmutable;

final readonly class Hours
{
    public const array DAYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    /** @param array<string, string> $hours such as ['mon' => '09:00-18:00'] */
    public function __construct(private array $hours) {}

    /** Keeps only what looks right. */
    public static function fromInput(mixed $input): self
    {
        $clean = [];
        foreach (self::DAYS as $day) {
            $value = is_array($input) && is_string($input[$day] ?? null) ? trim($input[$day]) : '';
            if (preg_match('/^([01]\d|2[0-3]):[0-5]\d-([01]\d|2[0-3]):[0-5]\d$/D', $value) === 1) {
                $clean[$day] = $value;
            }
        }

        return new self($clean);
    }

    public function on(DateTimeImmutable $day): ?string
    {
        return $this->hours[strtolower($day->format('D'))] ?? null;
    }

    public function isOpenAt(DateTimeImmutable $time): bool
    {
        $hours = $this->on($time);
        if ($hours === null) {
            return false;
        }
        [$from, $to] = explode('-', $hours);

        return $time->format('H:i') >= $from && $time->format('H:i') < $to;
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return $this->hours;
    }
}
