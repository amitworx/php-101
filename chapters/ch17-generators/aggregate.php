<?php

declare(strict_types=1);

/** @implements IteratorAggregate<int, string> */
final class Playlist implements IteratorAggregate, Countable
{
    /** @var list<string> */
    private array $songs = [];

    public function add(string $song): void
    {
        $this->songs[] = $song;
    }

    public function getIterator(): Generator
    {
        yield from $this->songs;
    }

    public function count(): int
    {
        return count($this->songs);
    }
}

$playlist = new Playlist();
$playlist->add('Morning Raga');
$playlist->add('Rainy Street');

foreach ($playlist as $number => $song) {
    echo $number + 1, '. ', $song, "\n";
}
echo count($playlist), " songs\n";
