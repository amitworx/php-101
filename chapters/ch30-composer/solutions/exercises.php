<?php

declare(strict_types=1);

// 1. composer install. It reads the lock file, so you get exactly the same versions.
// 2. 2.3.0 and 2.10.0. Ten is more than three, and 3.0.0 is a new major version.

// 3. Up to the next minor version.
function fitsTilde(string $version, string $wanted): bool
{
    [$major, $minor] = array_map(intval(...), explode('.', $wanted));

    return version_compare($version, $wanted, '>=')
        && version_compare($version, $major . '.' . ($minor + 1) . '.0', '<');
}
assert(fitsTilde('3.14.2', '3.14.2') && fitsTilde('3.14.30', '3.14.2'));
assert(!fitsTilde('3.14.1', '3.14.2') && !fitsTilde('3.15.0', '3.14.2'));

// 4. "packages" is a list, and each entry has a name and a version.
/** @return array<string, string> */
function lockedVersions(string $file): array
{
    $lock = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);

    return array_column($lock['packages'], 'version', 'name');
}
$versions = lockedVersions(__DIR__ . '/../../../composer.lock');
assert(isset($versions['monolog/monolog']));
assert(version_compare(ltrim($versions['monolog/monolog'], 'v'), '3.0', '>='));

echo "All checks passed.\n";
