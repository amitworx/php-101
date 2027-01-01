<?php

declare(strict_types=1);

final readonly class PasswordReset
{
    /** @param Closure(string $email, string $token): void $mail */
    public function __construct(private PDO $pdo, private Closure $mail) {}

    public function request(string $email, int $now): string
    {
        $query = $this->pdo->prepare('SELECT id FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetchColumn();
        if ($user !== false) {
            $token = bin2hex(random_bytes(32));
            $this->pdo->prepare('DELETE FROM resets WHERE user_id = ?')->execute([$user]);
            $this->pdo->prepare('INSERT INTO resets (hash, user_id, expires_at) VALUES (?, ?, ?)')
                ->execute([hash('sha256', $token), $user, $now + 1800]);
            ($this->mail)($email, $token);
        }

        return 'If this address is registered, we have sent you an email.';
    }

    public function finish(string $token, #[SensitiveParameter] string $password, int $now): bool
    {
        $query = $this->pdo->prepare('DELETE FROM resets WHERE hash = ? AND expires_at > ? RETURNING user_id');
        $query->execute([hash('sha256', $token), $now]);
        $user = $query->fetchColumn();
        $query->closeCursor();
        if ($user === false) {
            return false;
        }
        $this->pdo->prepare('UPDATE users SET password = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $user]);
        $this->pdo->prepare('DELETE FROM sessions WHERE user_id = ?')->execute([$user]);

        return true;
    }
}

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE users (id INTEGER PRIMARY KEY, email TEXT, password TEXT);
    CREATE TABLE resets (hash TEXT PRIMARY KEY, user_id INTEGER, expires_at INTEGER);
    CREATE TABLE sessions (id TEXT, user_id INTEGER);
    INSERT INTO users (email, password) VALUES ('asha@example.com', 'old hash')");

$letters = [];
$reset = new PasswordReset($pdo, function (string $email, string $token) use (&$letters): void {
    $letters[] = $token;
});
echo $reset->request('nobody@example.com', now: 0), "\n";
echo $reset->request('asha@example.com', now: 0), "\n";
echo count($letters), " mail was sent\n";

var_dump($reset->finish($letters[0], 'nine blue kettles', now: 2000));
$reset->request('asha@example.com', now: 2000);
var_dump($reset->finish($letters[1], 'nine blue kettles', now: 2100));
var_dump($reset->finish($letters[1], 'the thief\'s choice', now: 2200));
