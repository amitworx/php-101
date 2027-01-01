<?php

declare(strict_types=1);

interface Channel
{
    /** Sends the text and returns a short report. */
    public function send(string $text): string;
}

final class EmailChannel implements Channel
{
    public function send(string $text): string
    {
        return "email: $text";
    }
}

final class WhatsAppChannel implements Channel
{
    public function send(string $text): string
    {
        return "whatsapp: $text";
    }
}

final class Notifier
{
    public function __construct(private readonly Channel $channel) {}

    public function notify(string $text): string
    {
        return $this->channel->send($text);
    }
}

echo new Notifier(new EmailChannel())->notify('Your table is ready.'), "\n";
echo new Notifier(new WhatsAppChannel())->notify('Your table is ready.'), "\n";
