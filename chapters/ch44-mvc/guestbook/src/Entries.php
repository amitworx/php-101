<?php

declare(strict_types=1);

namespace GuestBook;

interface Entries
{
    public function add(Entry $entry): void;

    /** @return list<Entry> the newest first */
    public function latest(int $limit): array;
}
