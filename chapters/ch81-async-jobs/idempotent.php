<?php

declare(strict_types=1);

final readonly class Wallet
{
    public function __construct(private PDO $pdo)
    {
        $pdo->exec('CREATE TABLE wallets (owner TEXT PRIMARY KEY, points INTEGER NOT NULL);
            CREATE TABLE handled (message_id TEXT PRIMARY KEY);
            INSERT INTO wallets VALUES (\'asha\', 100)');
    }

    /** @param array{id: string, owner: string, points: int} $message */
    public function addPoints(array $message): string
    {
        $this->pdo->beginTransaction();
        $first = $this->pdo->prepare('INSERT INTO handled VALUES (?) ON CONFLICT DO NOTHING');
        $first->execute([$message['id']]);
        if ($first->rowCount() === 1) {
            $this->pdo->prepare('UPDATE wallets SET points = points + ? WHERE owner = ?')
                ->execute([$message['points'], $message['owner']]);
        }
        $this->pdo->commit();

        return $first->rowCount() === 1 ? 'done' : 'already done';
    }
}

$pdo = new PDO('sqlite::memory:');
$wallet = new Wallet($pdo);
$message = ['id' => 'M-1', 'owner' => 'asha', 'points' => 50];
echo $wallet->addPoints($message), "\n", $wallet->addPoints($message), "\n";
echo 'Points: ', $pdo->query('SELECT points FROM wallets')->fetchColumn(), "\n";
