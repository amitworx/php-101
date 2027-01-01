<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Monolog\Formatter\LineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

$handler = new StreamHandler('php://output', Level::Info);
$handler->setFormatter(new LineFormatter("%channel%.%level_name%: %message% %context%\n"));
$log = new Logger('shop', [$handler]);

$log->debug('Nobody sees this one.');
$log->info('Order placed', ['id' => 17, 'total' => 1099]);
$log->warning('Stock is low', ['product' => 'Lamp', 'left' => 2]);
