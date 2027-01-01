<?php

declare(strict_types=1);

$cook = new Fiber(function (string $dish): string {
    echo "  Put the water on for $dish\n";
    $news = Fiber::suspend('waiting for the water');
    echo "  Heard: $news. In it goes\n";
    Fiber::suspend('waiting for the timer');

    return "$dish is ready";
});

echo $cook->start('pasta'), "\n";
echo "Meanwhile, we chop onions\n";
echo $cook->resume('it boils'), "\n";
$cook->resume();
echo $cook->getReturn(), "\n";
