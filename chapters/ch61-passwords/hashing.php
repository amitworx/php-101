<?php

// Output varies from run to run.
declare(strict_types=1);

$password = 'seven green teapots';

$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash, "\n";
echo password_hash($password, PASSWORD_DEFAULT), "\n";
var_dump(password_verify($password, $hash), password_verify('Seven green teapots', $hash));

foreach (['md5' => fn () => md5($password), 'password_hash' => fn () => password_hash($password, PASSWORD_DEFAULT)] as $name => $work) {
    $start = hrtime(true);
    $work();
    printf("%-14s %8.3f ms\n", $name, (hrtime(true) - $start) / 1e6);
}
