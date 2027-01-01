<?php

declare(strict_types=1);

namespace Expenses;

final readonly class ImportResult
{
    /** @param list<string> $errors */
    public function __construct(public int $added, public int $alreadyKnown, public array $errors) {}
}
