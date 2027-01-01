<?php

// Output varies a little with the PHP version.
declare(strict_types=1);

final class SettingsBroken extends RuntimeException {}

/** @return array<string, mixed> */
function loadSettings(string $json): array
{
    try {
        return json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);
    } catch (JsonException $cause) {
        throw new SettingsBroken('The settings file is damaged.', previous: $cause);
    }
}

try {
    loadSettings('{"theme": ');
} catch (SettingsBroken $problem) {
    echo $problem->getMessage(), "\n";
    echo 'Because: ', $problem->getPrevious()->getMessage(), "\n";
}
