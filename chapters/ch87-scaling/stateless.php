<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

interface Sessions
{
    /** @return array<string, mixed> */
    public function load(string $id): array;

    /** @param array<string, mixed> $data */
    public function save(string $id, array $data): void;
}

final class OwnNotebook implements Sessions
{
    /** @var array<string, array<string, mixed>> */
    private array $data = [];

    public function load(string $id): array
    {
        return $this->data[$id] ?? [];
    }

    public function save(string $id, array $data): void
    {
        $this->data[$id] = $data;
    }
}

final readonly class SharedRedis implements Sessions
{
    public function __construct(private Predis\Client $redis, private string $prefix) {}

    public function load(string $id): array
    {
        return json_decode($this->redis->get($this->prefix . $id) ?? '[]', true);
    }

    public function save(string $id, array $data): void
    {
        $this->redis->setex($this->prefix . $id, 3600, json_encode($data, JSON_THROW_ON_ERROR));
    }
}

final readonly class Server
{
    public function __construct(public string $name, private Sessions $sessions) {}

    public function login(string $session, string $user): void
    {
        $this->sessions->save($session, ['user' => $user]);
        echo "  $this->name: $user has logged in\n";
    }

    public function visit(string $session): void
    {
        echo "  $this->name: Hello ", $this->sessions->load($session)['user'] ?? 'stranger, please log in', "\n";
    }
}

$redis = new SharedRedis(new Predis\Client('tcp://127.0.0.1:6391'), 'ch87:' . bin2hex(random_bytes(4)) . ':');
foreach (['Each has its own notebook' => [new OwnNotebook(), new OwnNotebook()], 'One notebook for all' => [$redis, $redis]] as $title => [$a, $b]) {
    echo "$title\n";
    new Server('Server A', $a)->login('s1', 'Asha');
    new Server('Server B', $b)->visit('s1');
}
