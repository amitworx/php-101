<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

$redis = new Predis\Client(['host' => '127.0.0.1', 'port' => 6391], ['prefix' => 'demo:' . getmypid() . ':']);

// A value with an expiry date
$redis->set('weather:pune', '31 degrees', 'EX', 600);
echo $redis->get('weather:pune'), ', for another ', $redis->ttl('weather:pune'), " seconds\n";
var_dump($redis->get('weather:moon'));

// A counter that can't lose anything, even with a thousand visitors at once
$redis->incr('visits');
echo 'Visits: ', $redis->incrby('visits', 41), "\n";

// A ranking, always sorted
$redis->zadd('scores', ['Asha' => 420, 'Ben' => 310, 'Cleo' => 505]);
$redis->zincrby('scores', 200, 'Ben');
foreach ($redis->zrevrange('scores', 0, 1, ['withscores' => true]) as $name => $score) {
    echo "$name: $score\n";
}

// A set: every member only once
echo $redis->sadd('online', ['Asha', 'Ben']), ' and ', $redis->sadd('online', ['Ben', 'Cleo']), " new\n";

$redis->del(['weather:pune', 'visits', 'scores', 'online']);
