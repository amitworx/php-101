<?php

declare(strict_types=1);

// This class comes from a package. We can't change it.
final class TurboSmsClient
{
    /** @param array{dest: string, body: string, flash: int} $data */
    public function dispatchMessage(array $data): array
    {
        return ['status_code' => str_starts_with($data['dest'], '+') ? 0 : 17];
    }
}

// This is how our program wants to talk about messages.
interface SmsSender
{
    /** @throws RuntimeException when the message can't be sent */
    public function send(string $phone, string $text): void;
}

final readonly class TurboSmsAdapter implements SmsSender
{
    public function __construct(private TurboSmsClient $client) {}

    public function send(string $phone, string $text): void
    {
        $answer = $this->client->dispatchMessage(['dest' => $phone, 'body' => $text, 'flash' => 0]);
        if ($answer['status_code'] !== 0) {
            throw new RuntimeException("The SMS to $phone failed.");
        }
    }
}

$sms = new TurboSmsAdapter(new TurboSmsClient());
$sms->send('+91-98-0000', 'Your parcel is here.');
echo "sent\n";
try {
    $sms->send('0000', 'Hello?');
} catch (RuntimeException $problem) {
    echo $problem->getMessage(), "\n";
}
