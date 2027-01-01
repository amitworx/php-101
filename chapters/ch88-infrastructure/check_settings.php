<?php

declare(strict_types=1);

/**
 * @param array<string, string> $settings
 * @return list<string>
 */
function problems(array $settings): array
{
    $on = fn (string $name): bool => filter_var($settings[$name] ?? '', FILTER_VALIDATE_BOOL);

    return array_values(array_filter([
        $on('display_errors') ? 'display_errors is on: visitors see your errors' : null,
        $on('log_errors') ? null : 'log_errors is off: nobody sees your errors',
        $on('session.cookie_secure') ? null : 'session.cookie_secure is off',
        $on('expose_php') ? 'expose_php is on' : null,
        ini_parse_quantity($settings['upload_max_filesize'] ?? '2M') > ini_parse_quantity($settings['post_max_size'] ?? '8M')
            ? 'upload_max_filesize is larger than post_max_size' : null,
    ]));
}

$live = parse_ini_file(__DIR__ . '/production.example.ini', scanner_mode: INI_SCANNER_RAW);
echo 'Our file: ', implode('; ', problems($live)) ?: 'fine', "\n";

$careless = ['display_errors' => 'On', 'log_errors' => 'On', 'session.cookie_secure' => '0', 'upload_max_filesize' => '20M'];
echo "A careless server:\n  ", implode("\n  ", problems($careless)), "\n";
