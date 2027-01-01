<?php

// Output varies from run to run.
declare(strict_types=1);

$folder = sys_get_temp_dir() . '/drill-' . bin2hex(random_bytes(4));
mkdir($folder);
$live = new PDO("sqlite:$folder/live.db");
$live->exec("CREATE TABLE orders (id INTEGER PRIMARY KEY, total INTEGER, created_at TEXT);
    INSERT INTO orders VALUES (1, 500, '2027-01-14 18:00'), (2, 799, '2027-01-15 01:30')");

// 1. Make the backup, and a checksum
$live->exec("VACUUM INTO '$folder/backup.db'");
file_put_contents("$folder/backup.sha256", hash_file('sha256', "$folder/backup.db"));

/** @return list<string> */
function drill(string $folder, DateTimeImmutable $now): array
{
    if (!hash_equals(file_get_contents("$folder/backup.sha256"), hash_file('sha256', "$folder/backup.db"))) {
        return ['the checksum is wrong: the file is damaged'];
    }
    copy("$folder/backup.db", "$folder/restored.db");
    $pdo = new PDO("sqlite:$folder/restored.db");
    $newest = new DateTimeImmutable($pdo->query('SELECT MAX(created_at) FROM orders')->fetchColumn());

    return array_values(array_filter([
        $pdo->query('PRAGMA integrity_check')->fetchColumn() === 'ok' ? null : 'the database is damaged',
        $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn() > 0 ? null : 'there are no orders',
        $newest > $now->modify('-24 hours') ? null : 'the newest order is from ' . $newest->format('j M'),
    ]));
}

$start = hrtime(true);
echo 'Drill on 15 January: ', implode(', ', drill($folder, new DateTimeImmutable('2027-01-15 08:00'))) ?: 'all is well', "\n";
printf("Time to restore: %.1f seconds\n", (hrtime(true) - $start) / 1e9);
echo 'Drill on 20 January: ', implode(', ', drill($folder, new DateTimeImmutable('2027-01-20 08:00'))), "\n";
file_put_contents("$folder/backup.db", 'x', FILE_APPEND);
echo 'A damaged file:      ', implode(', ', drill($folder, new DateTimeImmutable('2027-01-15 08:00'))), "\n";
