<?php

declare(strict_types=1);

// 1. a) No such file, so index.php  b) The file itself, with a year of caching  c) 404: only /index.php is run
//    d) 404  e) 301 to https

// 2. Certificates are needed for the test, so make a throwaway one first. See tools/check_servers.php
//    in the book's code, which does it for nginx, Apache and PHP-FPM.

// 3. -1 means "no limit". One script with a bug could then take all the memory.
/**
 * @param array<string, string> $settings
 * @return list<string>
 */
function moreProblems(array $settings): array
{
    $on = fn (string $name): bool => filter_var($settings[$name] ?? '', FILTER_VALIDATE_BOOL);

    return array_values(array_filter([
        ini_parse_quantity($settings['memory_limit'] ?? '128M') < 0 ? 'memory_limit has no limit' : null,
        !$on('opcache.validate_timestamps') && !$on('deploy.restarts_fpm') ? 'old code stays in OPcache' : null,
    ]));
}
assert(moreProblems(['memory_limit' => '-1', 'opcache.validate_timestamps' => '1']) === ['memory_limit has no limit']);
assert(moreProblems(['opcache.validate_timestamps' => '0']) === ['old code stays in OPcache']);
assert(moreProblems(['opcache.validate_timestamps' => '0', 'deploy.restarts_fpm' => '1']) === []);

// 4. Give the group to shop, and let it write: chgrp -R shop var/log && chmod -R g+w var/log.
//    Not 777, and don't give the code to shop.

echo "All checks passed.\n";
