<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Monolog\Formatter\LineFormatter;
use Monolog\Handler\{FingersCrossedHandler, StreamHandler};
use Monolog\{Level, Logger};

$screen = new StreamHandler('php://output');
$screen->setFormatter(new LineFormatter("%level_name%: %message% %context%\n"));
$logger = new Logger('shop', [new FingersCrossedHandler($screen, Level::Error)]);

$logger->debug('Basket loaded', ['products' => 3]);
$logger->info('Voucher used', ['code' => 'WINTER']);
echo "(nothing so far)\n";
$logger->error('Payment failed', ['order' => 7]);
