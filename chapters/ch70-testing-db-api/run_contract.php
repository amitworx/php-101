<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/tests.php';

runTests(__DIR__ . '/tests/InMemoryOrdersTest.php');
echo "\n";
runTests(__DIR__ . '/tests/DatabaseOrdersTest.php');
