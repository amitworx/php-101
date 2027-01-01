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
}

$first = new Draft('Chapter 1', new Author('Mira'));
$second = clone $first;

$second->title = 'Chapter 2';
$second->author->name = 'Jon';

echo "$first->title by {$first->author->name}\n";
echo "$second->title by {$second->author->name}\n";
