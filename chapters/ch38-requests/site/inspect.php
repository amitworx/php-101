<?php

declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

echo 'Method:  ', $_SERVER['REQUEST_METHOD'], "\n";
echo 'Path:    ', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), "\n";
echo 'GET:     ', json_encode($_GET), "\n";
echo 'POST:    ', json_encode($_POST), "\n";
echo 'Cookies: ', json_encode($_COOKIE), "\n";
echo 'Browser: ', $_SERVER['HTTP_USER_AGENT'] ?? 'unknown', "\n";
