<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Monolog\Formatter\JsonFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Monolog\LogRecord;

$handler = new StreamHandler('php://output');
$handler->setFormatter(new JsonFormatter());

$log = new Logger('shop', [$handler]);
$log->pushProcessor(function (LogRecord $record): LogRecord {
    $record->extra['request_id'] = 'req-81f3';

    return $record->with(datetime: new Monolog\JsonSerializableDateTimeImmutable(false)->setTimestamp(0));
});

$log->info('Payment started', ['order' => 17, 'amount' => 1099]);
$log->error('Payment failed', ['order' => 17, 'reason' => 'card expired']);
