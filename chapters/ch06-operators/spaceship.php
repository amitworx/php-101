<?php

declare(strict_types=1);

echo 3 <=> 8, "\n";
echo 8 <=> 8, "\n";
echo 9 <=> 8, "\n";

$players = [
    ['name' => 'Ravi', 'points' => 70],
    ['name' => 'Anu', 'points' => 95],
    ['name' => 'Bina', 'points' => 70],
];

usort($players, fn ($a, $b) => [$b['points'], $a['name']] <=> [$a['points'], $b['name']]);

foreach ($players as $player) {
    echo $player['points'], ' ', $player['name'], "\n";
}
