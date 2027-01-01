<?php

declare(strict_types=1);

$pdo = PDO::connect('sqlite::memory:');
echo $pdo::class, "\n";

$pdo->createFunction('initials', fn (string $name): string => implode('', array_map(
    fn (string $word): string => mb_substr($word, 0, 1),
    explode(' ', $name),
)));
echo $pdo->query("SELECT initials('Mira Sen')")->fetchColumn(), "\n";
