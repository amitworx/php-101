<?php

declare(strict_types=1);

$post = 'Learning #php today. Loving #regex, and a bit of #coffee2go!';

preg_match_all('/#(\w+)/', $post, $matches);
echo implode(', ', $matches[1]), "\n";

preg_match_all('/(?<item>\w+): (?<price>\d+)/', 'tea: 20, cake: 65', $rows, PREG_SET_ORDER);
foreach ($rows as $row) {
    echo "{$row['item']} costs {$row['price']}\n";
}
