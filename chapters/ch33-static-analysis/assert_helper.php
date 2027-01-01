<?php

declare(strict_types=1);

/** @phpstan-assert positive-int $value */
function mustBeId(mixed $value): void
{
    if (!is_int($value) || $value < 1) {
        throw new InvalidArgumentException('That isn\'t a valid id.');
    }
}

function loadUser(mixed $id): string
{
    mustBeId($id);

    return "user number $id";
}

echo loadUser(7), "\n";
