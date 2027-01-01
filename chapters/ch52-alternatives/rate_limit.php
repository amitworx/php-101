<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

final readonly class RateLimit
{
    public function __construct(private Predis\Client $redis, private int $max, private int $seconds) {}

    public function allows(string $who): bool
    {
        $key = "limit:$who";
        // Both steps happen together on the server, so nobody can slip in between.
        $count = $this->redis->eval(
            "local n = redis.call('INCR', KEYS[1])
             if n == 1 then redis.call('EXPIRE', KEYS[1], ARGV[1]) end
             return n",
            1,
            $key,
            $this->seconds,
        );

        return $count <= $this->max;
    }
}

$redis = new Predis\Client(['host' => '127.0.0.1', 'port' => 6391], ['prefix' => 'limit:' . getmypid() . ':']);
$limit = new RateLimit($redis, max: 3, seconds: 60);

for ($try = 1; $try <= 5; $try++) {
    echo "Try $try: ", $limit->allows('asha') ? 'allowed' : 'please wait', "\n";
}
echo 'Ben: ', $limit->allows('ben') ? 'allowed' : 'please wait', "\n";
$redis->del(['limit:asha', 'limit:ben']);
