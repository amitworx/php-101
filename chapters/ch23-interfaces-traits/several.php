<?php

declare(strict_types=1);

interface HasPrice
{
    public function price(): int;
}

interface HasWeight
{
    public function grams(): int;
}

final readonly class Book implements HasPrice, HasWeight
{
    public function price(): int { return 350; }
    public function grams(): int { return 420; }
}

final readonly class Ebook implements HasPrice
{
    public function price(): int { return 199; }
}

function postage(HasWeight ...$things): int
{
    $grams = array_sum(array_map(fn (HasWeight $t): int => $t->grams(), $things));

    return 20 + intdiv($grams, 100) * 5;
}

echo postage(new Book(), new Book()), "\n";
var_dump(new Ebook() instanceof HasWeight);
