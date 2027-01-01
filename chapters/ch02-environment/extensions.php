<?php

$needed = [
    'mbstring' => 'text in every language',
    'intl' => 'sorting and formatting for each country',
    'pdo_sqlite' => 'a small database in one file',
    'sodium' => 'encryption',
];

foreach ($needed as $extension => $job) {
    $mark = extension_loaded($extension) ? 'ready  ' : 'MISSING';
    echo "$mark $extension ($job)\n";
}
