<?php

declare(strict_types=1);

echo preg_replace('/\s+/', ' ', "too    many \n  spaces"), "\n";
echo preg_replace('/(\d{4})-(\d{2})-(\d{2})/', '$3.$2.$1', 'Due: 2027-02-28'), "\n";
echo preg_replace('/\d(?=\d{4})/', '*', 'Card 4000123412341234'), "\n";

echo preg_replace_callback(
    '/\d+/',
    fn (array $m): string => (string) ($m[0] * 2),
    'Mix 3 eggs with 200 g flour',
), "\n";

print_r(preg_split('/[\s,;]+/', 'red, green;blue  white'));
