<?php

declare(strict_types=1);

final class EmailChannel
{
    public function send(string $text): string
    {
        return "email: $text";
    }
}

final class SmsChannel
{
    public function send(string $text): string
    {
        return 'sms: ' . mb_strimwidth($text, 0, 20, '...');
    }
}

final class Notifier
{
    public function __construct(private readonly EmailChannel|SmsChannel $channel) {}

    public function notify(string $text, bool $urgent = false): string
    {
        return $this->channel->send($urgent ? "URGENT! $text" : $text);
    }
}

echo new Notifier(new EmailChannel())->notify('Your parcel has arrived.'), "\n";
echo new Notifier(new SmsChannel())->notify('Your parcel has arrived.', urgent: true), "\n";
