<?php

declare(strict_types=1);

// 1. Release 1: the code always asks for and writes the email. Then fill the gaps in the old rows (or ask the
//    customers). Release 2: the migration with NOT NULL. In PostgreSQL, first as a check that isn't validated
//    yet, so that the table isn't locked for long.

// 2. The new code must understand both formats, as with the event versions in Chapter 83. In a later release,
//    when no old jobs are left, you remove the old one.

// 3. It builds on the live server and includes the development tools (--no-dev is missing), and for a few
//    seconds, old and new files are mixed. There's no reload of PHP-FPM, no restart of the workers, no health
//    check and no way back. And the migration runs when the new code is already in use.

// 4. Newest first. The current one is kept in addition to the others.
/**
 * @param list<string> $releases
 * @return list<string>
 */
function releasesToDelete(array $releases, string $current, int $keep): array
{
    return array_values(array_filter(array_slice($releases, $keep), fn (string $release): bool => $release !== $current));
}
assert(releasesToDelete(['e', 'd', 'c', 'b', 'a'], 'e', 3) === ['b', 'a']);
assert(releasesToDelete(['e', 'd', 'c', 'b', 'a'], 'b', 3) === ['a']);
assert(releasesToDelete(['e'], 'e', 3) === []);

echo "All checks passed.\n";
