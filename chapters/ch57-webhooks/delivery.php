<?php

declare(strict_types=1);

require __DIR__ . '/src/Signature.php';

final class Delivery
{
    public string $status = 'pending';
    public int $tries = 0;
    public int $nextTry = 0;

    public function __construct(public readonly string $body) {}
}

final readonly class Sender
{
    private const array PAUSES = [60, 300, 1800, 7200, 86400];

    /** @param Closure(string $body, string $signature): int $send returns the status code */
    public function __construct(private Signature $signature, private Closure $send) {}

    public function attempt(Delivery $delivery, int $now): void
    {
        if ($delivery->status !== 'pending' || $now < $delivery->nextTry) {
            return;
        }
        $status = ($this->send)($delivery->body, $this->signature->header($delivery->body, $now));
        $delivery->tries++;
        if ($status >= 200 && $status < 300) {
            $delivery->status = 'delivered';
        } elseif (!isset(self::PAUSES[$delivery->tries - 1])) {
            $delivery->status = 'failed';
        } else {
            $delivery->nextTry = $now + self::PAUSES[$delivery->tries - 1];
        }
    }
}

$answers = [500, 0, 204];
$sender = new Sender(new Signature(['secret']), function (string $body, string $signature) use (&$answers): int {
    return array_shift($answers);
});
$delivery = new Delivery('{"id": "evt_9", "type": "order.shipped"}');
foreach ([0, 30, 60, 360] as $now) {
    $sender->attempt($delivery, $now);
    echo "$now s: {$delivery->status}, {$delivery->tries} tries, next at {$delivery->nextTry} s\n";
}
