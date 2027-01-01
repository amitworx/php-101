<?php

declare(strict_types=1);

interface Notifier
{
    public function notify(string $text): string;
}

final readonly class SmsNotifier implements Notifier
{
    public function notify(string $text): string
    {
        return "SMS: $text";
    }
}

final readonly class LogNotifier implements Notifier
{
    public function notify(string $text): string
    {
        return "only in the log: $text";
    }
}

/** The only place that knows the real classes. */
function notifierFor(string $environment): Notifier
{
    return $environment === 'production' ? new SmsNotifier() : new LogNotifier();
}

echo notifierFor('production')->notify('Your lamp is on its way'), "\n";
echo notifierFor('development')->notify('Your lamp is on its way'), "\n";
