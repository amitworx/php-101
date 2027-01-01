<?php

declare(strict_types=1);

$email = '  Priya.Nair@Example.com ';
$email = strtolower(trim($email));
echo $email, "\n";

var_dump(str_contains($email, '@'));
var_dump(str_starts_with($email, 'priya'));
var_dump(str_ends_with($email, '.in'));

echo str_replace('.com', '.org', $email), "\n";
echo substr('2027-01-15', 0, 4), "\n";

$words = explode(' ', 'the quick brown fox');
echo count($words), ' words, joined again: ', implode('-', $words), "\n";
echo str_pad('7', 3, '0', STR_PAD_LEFT), "\n";
