<?php

declare(strict_types=1);

final class Author
{
    public function __construct(public string $name) {}
}

final class Draft
{
    public function __construct(
        public string $title,
        public Author $author,
    ) {}

    public function __clone()
    {
        $this->author = clone $this->author;
    }
}

$first = new Draft('Chapter 1', new Author('Mira'));
$second = clone $first;
$second->author->name = 'Jon';

echo $first->author->name, ', ', $second->author->name, "\n";
