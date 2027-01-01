<?php

declare(strict_types=1);

$queue = ['Asha', 'Ben', 'Chitra'];

echo $queue[0], ' is first. ', count($queue), " people are waiting.\n";

$queue[] = 'Dev';            // join at the end
$next = array_shift($queue); // take from the front
echo "$next, please! Still waiting: ", implode(', ', $queue), "\n";

var_dump(in_array('Ben', $queue, strict: true));
echo $queue[10] ?? 'Nobody there', "\n";
