<?php

declare(strict_types=1);

function rightsFromService(string $user): array
{
    throw new RuntimeException('The service for rights is down.');
}

function mayDeleteOpen(string $user): bool
{
    $denied = false;
    try {
        $denied = !in_array('delete', rightsFromService($user), true);
    } catch (RuntimeException) {
        // we'll look at this later
    }

    return !$denied;
}

function mayDeleteClosed(string $user): bool
{
    try {
        return in_array('delete', rightsFromService($user), true);
    } catch (RuntimeException) {
        return false;
    }
}

var_dump(mayDeleteOpen('stranger'), mayDeleteClosed('stranger'));
