<?php

declare(strict_types=1);

/** Does $version fit the rule ^$wanted? For versions from 1.0 on. */
function fitsCaret(string $version, string $wanted): bool
{
    $nextMajor = (int) $wanted + 1;

    return version_compare($version, $wanted, '>=')
        && version_compare($version, "$nextMajor.0.0", '<');
}

foreach (['3.13.9', '3.14.0', '3.20.1', '4.0.0'] as $version) {
    echo $version, fitsCaret($version, '3.14') ? " fits\n" : " doesn't fit\n";
}
