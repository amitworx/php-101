<?php

declare(strict_types=1);

namespace GuestBook;

use DateTimeImmutable;
use RuntimeException;

final readonly class JsonEntries implements Entries
{
    public function __construct(private string $file) {}

    public function add(Entry $entry): void
    {
        $line = json_encode([
            'name' => $entry->name,
            'text' => $entry->text,
            'at' => $entry->writtenAt->format(DATE_ATOM),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        if (file_put_contents($this->file, $line . "\n", FILE_APPEND | LOCK_EX) === false) {
            throw new RuntimeException('The guest book could not be saved.');
        }
    }

    public function latest(int $limit): array
    {
        $lines = is_file($this->file) ? file($this->file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

        return array_map(function (string $line): Entry {
            $data = json_decode($line, true, flags: JSON_THROW_ON_ERROR);

            return new Entry($data['name'], $data['text'], new DateTimeImmutable($data['at']));
        }, array_reverse(array_slice($lines, -$limit)));
    }
}
