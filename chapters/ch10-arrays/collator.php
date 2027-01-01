<?php

declare(strict_types=1);

$names = ['Zoe', 'Émile', 'eva', 'Adam'];

sort($names);
echo implode(', ', $names), "\n";

(new Collator('en'))->sort($names);
echo implode(', ', $names), "\n";
