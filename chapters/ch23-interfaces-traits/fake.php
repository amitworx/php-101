<?php

declare(strict_types=1);

interface Channel
{
    public function send(string $text): string;
}

final class FakeChannel implements Channel
{
    /** @var list<string> */
    public array $sent = [];

    public function send(string $text): string
    {
        $this->sent[] = $text;

        return 'remembered';
    }
}

function remindAll(Channel $channel, string ...$names): void
{
    foreach ($names as $name) {
        $channel->send("Dear $name, see you tomorrow!");
    }
}

$fake = new FakeChannel();
remindAll($fake, 'Asha', 'Ben');

echo count($fake->sent), " messages, the first: {$fake->sent[0]}\n";
