<?php

declare(strict_types=1);

mt_srand(42);
$first = [mt_rand(1, 100), mt_rand(1, 100), mt_rand(1, 100)];
mt_srand(42);
$second = [mt_rand(1, 100), mt_rand(1, 100), mt_rand(1, 100)];
echo 'The same "random" numbers again: ', $first === $second ? 'yes' : 'no', "\n";

$token = bin2hex(random_bytes(32));
echo strlen($token), " characters for a token\n";
echo 'A number for a lottery: ', random_int(1, 49) <= 49 ? 'fine' : 'impossible', "\n";

$random = new Random\Randomizer(new Random\Engine\Secure());
echo strlen($random->getBytesFromString('abcdefghjkmnpqrstuvwxyz23456789', 12)), " characters that are easy to read\n";
