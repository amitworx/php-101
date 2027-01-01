<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');

$request = "GET /hello.php?name=Asha HTTP/1.1\r\n"
    . "Host: localhost\r\n"
    . "Accept: text/html\r\n"
    . "Connection: close\r\n"
    . "\r\n";

$line = stream_socket_client("tcp://$site->host");
fwrite($line, $request);
$response = new Answer((string) stream_get_contents($line));

echo ">>> We say:\n$request", "<<< The server says:\n$response";
