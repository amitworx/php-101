<?php

declare(strict_types=1);

require __DIR__ . '/guestbook/bootstrap.php';

use GuestBook\Entries;
use GuestBook\Entry;
use GuestBook\SignGuestBook;

$memory = new class implements Entries {
    /** @var list<Entry> */
    public array $all = [];

    public function add(Entry $entry): void { $this->all[] = $entry; }
    public function latest(int $limit): array { return array_slice(array_reverse($this->all), 0, $limit); }
};
$sign = new SignGuestBook($memory, fn () => new DateTimeImmutable('2027-01-15'));

print_r($sign('', str_repeat('x', 501)));
var_dump($sign('  Asha ', 'Hello!'), $memory->latest(1)[0]->name);
