<?php

declare(strict_types=1);

final readonly class ConsentLog
{
    public function __construct(private PDO $pdo)
    {
        $pdo->exec('CREATE TABLE consents (id INTEGER PRIMARY KEY, person TEXT, purpose TEXT, given INTEGER, text_version TEXT, at TEXT)');
    }

    public function record(string $person, string $purpose, bool $given, string $textVersion, string $at): void
    {
        $this->pdo->prepare('INSERT INTO consents (person, purpose, given, text_version, at) VALUES (?, ?, ?, ?, ?)')
            ->execute([$person, $purpose, (int) $given, $textVersion, $at]);
    }

    public function has(string $person, string $purpose): bool
    {
        $query = $this->pdo->prepare('SELECT given FROM consents WHERE person = ? AND purpose = ? ORDER BY id DESC LIMIT 1');
        $query->execute([$person, $purpose]);

        return (bool) $query->fetchColumn(); // nothing stored means no
    }
}

$consents = new ConsentLog(new PDO('sqlite::memory:'));
var_dump($consents->has('asha', 'newsletter'));
$consents->record('asha', 'newsletter', true, 'v3', '2027-01-02 10:00');
var_dump($consents->has('asha', 'newsletter'), $consents->has('asha', 'statistics'));
$consents->record('asha', 'newsletter', false, 'v3', '2027-01-14 18:30');
var_dump($consents->has('asha', 'newsletter'));
