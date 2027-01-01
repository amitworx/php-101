<?php

declare(strict_types=1);

/** The fixed text at the end comes from the WebSocket standard, RFC 6455. */
function acceptKey(string $key): string
{
    return base64_encode(sha1($key . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
}

$key = base64_encode('sixteen letters!');
echo "Browser:\n  GET /chat HTTP/1.1\n  Upgrade: websocket\n  Connection: Upgrade\n  Sec-WebSocket-Key: $key\n\n";
echo "Server:\n  HTTP/1.1 101 Switching Protocols\n  Upgrade: websocket\n  Connection: Upgrade\n";
echo '  Sec-WebSocket-Accept: ', acceptKey($key), "\n";
