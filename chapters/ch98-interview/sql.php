<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_NUM]);
$pdo->exec("CREATE TABLE staff (id INTEGER PRIMARY KEY, name TEXT, team TEXT, salary INTEGER, boss_id INTEGER);
    INSERT INTO staff VALUES (1, 'Asha', 'Web', 90, NULL), (2, 'Ben', 'Web', 70, 1), (3, 'Cleo', 'Web', 90, 1),
        (4, 'Dev', 'Data', 80, 1), (5, 'Esha', 'Data', 95, 4), (6, 'Finn', NULL, 60, 4)");

$questions = [
    'The second-highest salary' => 'SELECT MAX(salary) FROM staff WHERE salary < (SELECT MAX(salary) FROM staff)',
    'Teams with an average above 84' => 'SELECT team, ROUND(AVG(salary), 1) FROM staff WHERE team IS NOT NULL GROUP BY team HAVING AVG(salary) > 84',
    'The best paid in each team' => 'SELECT team, name FROM (SELECT team, name, RANK() OVER (PARTITION BY team ORDER BY salary DESC) AS place
        FROM staff WHERE team IS NOT NULL) WHERE place = 1 ORDER BY team, name',
    'Who earns more than their boss?' => 'SELECT s.name FROM staff s JOIN staff b ON b.id = s.boss_id WHERE s.salary > b.salary',
    'Salaries that occur twice' => 'SELECT salary, COUNT(*) FROM staff GROUP BY salary HAVING COUNT(*) > 1',
    'Who is nobody\'s boss?' => 'SELECT name FROM staff s WHERE NOT EXISTS (SELECT 1 FROM staff w WHERE w.boss_id = s.id)',
];
foreach ($questions as $question => $sql) {
    echo "$question: ", implode(' | ', array_map(fn (array $row): string => implode(' ', $row), $pdo->query($sql)->fetchAll())), "\n";
}
