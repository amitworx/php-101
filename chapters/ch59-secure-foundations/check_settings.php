<?php

// Output varies from computer to computer.
declare(strict_types=1);

$wanted = [
    'display_errors' => false,
    'log_errors' => true,
    'expose_php' => false,
    'session.cookie_secure' => true,
    'session.cookie_httponly' => true,
    'session.use_strict_mode' => true,
    'allow_url_include' => false,
];
foreach ($wanted as $name => $value) {
    $actual = filter_var(ini_get($name), FILTER_VALIDATE_BOOL);
    echo $actual === $value ? 'ok      ' : 'CHANGE  ', str_pad($name, 26), $value ? 'On' : 'Off', "\n";
}
