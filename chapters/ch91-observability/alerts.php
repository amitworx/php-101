<?php

declare(strict_types=1);

final class Alert
{
    private ?int $since = null;
    private bool $ringing = false;

    public function __construct(private readonly string $name, private readonly float $limit, private readonly int $forMinutes) {}

    public function check(int $minute, float $value): ?string
    {
        if ($value <= $this->limit) {
            $this->since = null;
            $wasRinging = $this->ringing;
            $this->ringing = false;

            return $wasRinging ? "minute $minute: $this->name is fine again" : null;
        }
        $this->since ??= $minute;
        if (!$this->ringing && $minute - $this->since >= $this->forMinutes) {
            $this->ringing = true;

            return "minute $minute: ALARM, $this->name is at $value %";
        }

        return null;
    }
}

$alert = new Alert('error rate', limit: 2.0, forMinutes: 5);
$rates = [0.1, 9.0, 0.2, 0.1, 3.5, 4.0, 6.1, 5.5, 5.0, 4.8, 4.9, 0.3];
foreach ($rates as $minute => $rate) {
    $news = $alert->check($minute, $rate);
    echo $news === null ? '' : "$news\n";
}
