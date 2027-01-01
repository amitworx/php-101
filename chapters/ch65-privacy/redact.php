<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Monolog\Formatter\LineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;

final class RedactProcessor implements ProcessorInterface
{
    private const string SECRET_KEYS = '/pass|secret|token|key|authorization|card|iban/i';

    public function __invoke(LogRecord $record): LogRecord
    {
        return $record->with(message: $this->text($record->message), context: $this->clean($record->context));
    }

    /**
     * @param array<array-key, mixed> $data
     * @return array<array-key, mixed>
     */
    private function clean(array $data): array
    {
        foreach ($data as $name => $value) {
            $data[$name] = match (true) {
                is_string($name) && preg_match(self::SECRET_KEYS, $name) === 1 => '[hidden]',
                is_array($value) => $this->clean($value),
                is_string($value) => $this->text($value),
                default => $value,
            };
        }

        return $data;
    }

    private function text(string $text): string
    {
        return (string) preg_replace(
            ['/[\w.+-]+@[\w-]+(\.[\w-]+)+/', '/\b\d(?:[ -]?\d){12,18}\b/'],
            ['[email]', '[number]'],
            $text,
        );
    }
}

$handler = new StreamHandler('php://output');
$handler->setFormatter(new LineFormatter("%level_name%: %message% %context%\n"));
$log = new Logger('shop', [$handler], [new RedactProcessor()]);

$log->info('Order by asha@example.com', ['order' => 17, 'card_number' => '4111 1111 1111 1111']);
$log->warning('Payment failed', ['request' => ['token' => 'abc123', 'note' => 'my card 4111111111111111 was refused']]);
