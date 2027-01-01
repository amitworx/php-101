<?php

declare(strict_types=1);

final class TempFile
{
    public function __construct(public string $path) {}

    public function __destruct()
    {
        echo "  (would delete $this->path)\n";
    }
}

$fromCookie = 'O:8:"TempFile":1:{s:4:"path";s:12:"/etc/shop.db";}';

echo "Unsafe:\n";
unserialize($fromCookie);

echo "With a list of allowed classes:\n";
echo '  ', get_debug_type(unserialize($fromCookie, ['allowed_classes' => false])), "\n";

echo "JSON:\n";
echo '  ', get_debug_type(json_decode('{"path": "/etc/shop.db"}', true)), "\n";
