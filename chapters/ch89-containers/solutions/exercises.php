<?php

declare(strict_types=1);

// 1. The live image is much smaller, because neither Composer nor the compilers are in it. See "docker images".
// 2. Every change to any file makes Docker fetch all packages again, because everything after a changed line is rebuilt.
// 3. a) Alive (and ready)  b) Ready  c) Neither. Mails go through the queue, and the site works without
//    d) Ready, if nothing works without it, for example because of the sessions

// 4. With few requests, chance decides. A small allowance keeps us from stopping because of a single error.
function canaryDecision(float $oldErrorRate, float $newErrorRate, int $newRequests): string
{
    return match (true) {
        $newRequests < 500 => 'wait',
        $newErrorRate > $oldErrorRate * 1.5 + 0.001 => 'stop',
        default => 'continue',
    };
}
assert(canaryDecision(0.01, 0.5, 20) === 'wait');
assert(canaryDecision(0.01, 0.03, 1000) === 'stop');
assert(canaryDecision(0.01, 0.011, 1000) === 'continue');
assert(canaryDecision(0.0, 0.0005, 2000) === 'continue');

echo "All checks passed.\n";
