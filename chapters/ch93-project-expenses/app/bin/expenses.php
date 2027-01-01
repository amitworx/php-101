#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/../src/application.php';

$home = getenv('HOME') ?: getenv('USERPROFILE') ?: '.';
exit(Expenses\application(getenv('EXPENSES_DB') ?: "$home/expenses.db")->run());
