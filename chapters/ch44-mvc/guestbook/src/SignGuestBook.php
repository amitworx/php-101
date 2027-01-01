<?php

declare(strict_types=1);

namespace GuestBook;

use Closure;

final readonly class SignGuestBook
{
    /** @param Closure(): \DateTimeImmutable $now */
    public function __construct(private Entries $entries, private Closure $now) {}

    /** @return array<string, string> what's wrong, by field */
    public function __invoke(string $name, string $text): array
    {
        $name = trim($name);
        $text = trim(str_replace("\r\n", "\n", $text));

        $errors = array_filter([
            'name' => match (true) {
                $name === '' => 'Please tell us your name.',
                mb_strlen($name) > 50 => 'Please use at most 50 characters for your name.',
                default => null,
            },
            'text' => match (true) {
                $text === '' => 'Please write something.',
                mb_strlen($text) > 500 => 'Please use at most 500 characters.',
                default => null,
            },
        ]);
        if ($errors === []) {
            $this->entries->add(new Entry($name, $text, ($this->now)()));
        }

        return $errors;
    }
}
