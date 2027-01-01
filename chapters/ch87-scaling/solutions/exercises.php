<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';

// 1. 80 fit in, and 150 x 0.12 x 1.3 = 24 are needed. That's plenty.
assert(intdiv(6000, 75) === 80 && (int) ceil(150 * 0.12 * 1.3) === 24);

// 2. a) Yes, it prevents it: each has its own counter. Use Redis INCR  b) No problem
//    c) Mostly fine: the servers may differ for a minute  d) Yes. Use shared storage

// 3. Everything to the left of the first unknown address could be made up.
/** @param list<string> $trusted */
function clientIp(string $remoteAddress, ?string $forwardedFor, array $trusted): string
{
    $chain = [...array_map(trim(...), $forwardedFor === null ? [] : explode(',', $forwardedFor)), $remoteAddress];
    foreach (array_reverse($chain) as $address) {
        if (!in_array($address, $trusted, true)) {
            return filter_var($address, FILTER_VALIDATE_IP) !== false ? $address : $remoteAddress;
        }
    }

    return $remoteAddress;
}
assert(clientIp('10.0.0.1', '203.0.113.9', ['10.0.0.1']) === '203.0.113.9');
assert(clientIp('10.0.0.1', '1.1.1.1, 203.0.113.9', ['10.0.0.1']) === '203.0.113.9'); // 1.1.1.1 was made up
assert(clientIp('198.51.100.7', '1.1.1.1', ['10.0.0.1']) === '198.51.100.7');        // didn't come from the balancer

// 4. NX: only the first one gets it. The lock stays until it expires, so that a server whose clock is
//    a few seconds late doesn't run the job again.
function onlyOnce(Predis\Client $redis, string $job, string $minute, callable $work): bool
{
    if ($redis->set("cron:$job:$minute", gethostname() ?: '?', 'EX', 3600, 'NX') === null) {
        return false;
    }
    $work();

    return true;
}
$redis = new Predis\Client('tcp://127.0.0.1:6391');
$job = 'report-' . bin2hex(random_bytes(4));
$runs = 0;
for ($server = 1; $server <= 5; $server++) {
    onlyOnce($redis, $job, '2027-01-15 03:00', function () use (&$runs): void {
        $runs++;
    });
}
assert($runs === 1);

echo "All checks passed.\n";
