<?php

declare(strict_types=1);

[$latitude, $longitude] = [18.52, 73.86];
echo "$latitude / $longitude\n";

['name' => $name, 'city' => $city] = ['name' => 'Omar', 'age' => 41, 'city' => 'Leh'];
echo "$name lives in $city\n";

$players = [['Ira', 90], ['Sam', 75]];
foreach ($players as [$player, $points]) {
    echo "$player has $points points\n";
}

[, $second] = ['gold', 'silver', 'bronze'];
echo "$second\n";
