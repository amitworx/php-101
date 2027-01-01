<?php

declare(strict_types=1);

final class MemorySessions implements
    SessionHandlerInterface,
    SessionIdInterface,
    SessionUpdateTimestampHandlerInterface
{
    /** @var array<string, string> */
    public array $data = [];

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function read(string $id): string { return $this->data[$id] ?? ''; }
    public function write(string $id, string $data): bool
    {
        $this->data[$id] = $data;

        return true;
    }
    public function destroy(string $id): bool
    {
        unset($this->data[$id]);

        return true;
    }
    public function gc(int $max_lifetime): int { return 0; }
    public function create_sid(): string { return bin2hex(random_bytes(32)); }
    public function validateId(string $id): bool { return isset($this->data[$id]); }
    public function updateTimestamp(string $id, string $data): bool { return $this->write($id, $data); }
}

$storage = new MemorySessions();
session_set_save_handler($storage);
session_id('demo');
session_start(['use_cookies' => false, 'use_strict_mode' => false, 'cache_limiter' => '']);
$_SESSION['basket'] = ['lamp' => 2];
session_write_close();

print_r($storage->data);
