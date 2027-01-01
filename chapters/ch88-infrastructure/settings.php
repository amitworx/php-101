<?php

declare(strict_types=1);

require __DIR__ . '/src/Settings.php';

foreach ([
    ['DATABASE_URL' => 'pgsql:host=db', 'APP_ENV' => 'prod', 'APP_KEY' => 'a-long-random-key'],
    ['DATABASE_URL' => '', 'APP_ENV' => 'prod'],
    ['DATABASE_URL' => 'pgsql:host=db', 'APP_ENV' => 'production', 'APP_KEY' => 'a-long-random-key'],
] as $env) {
    try {
        $settings = Settings::fromEnvironment($env);
        echo "Ready in $settings->environment, mail port $settings->mailPort\n";
    } catch (RuntimeException $problem) {
        echo 'Not starting: ', $problem->getMessage(), "\n";
    }
}
