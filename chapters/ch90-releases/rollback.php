<?php

declare(strict_types=1);

/** @param list<string> $releases the newest first */
function previousRelease(array $releases, string $current): string
{
    $position = array_search($current, $releases, true);

    return $position === false ? throw new DomainException("There is no release $current.")
        : $releases[$position + 1] ?? throw new DomainException('There is nothing older to go back to.');
}

$releases = ['3f9ac21', '1b2c3d4', '9e8d7c6'];
echo previousRelease($releases, '3f9ac21'), "\n";
echo previousRelease($releases, '1b2c3d4'), "\n";
try {
    previousRelease($releases, '9e8d7c6');
} catch (DomainException $problem) {
    echo $problem->getMessage(), "\n";
}
