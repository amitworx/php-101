<?php

declare(strict_types=1);

namespace Cms;

use PDO;

final class Auth
{
    private const int MOST_ATTEMPTS = 5;
    private const int WAIT_SECONDS = 900;

    private ?User $user = null;

    public function __construct(private readonly PDO $pdo)
    {
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true, 'cookie_secure' => isset($_SERVER['HTTPS'])]);
        if (isset($_SESSION['user'])) {
            $query = $pdo->prepare('SELECT id, name, role FROM users WHERE id = ?');
            $query->execute([$_SESSION['user']]);
            $row = $query->fetch();
            $this->user = $row === false ? null : new User((int) $row['id'], $row['name'], Role::from($row['role']));
        }
    }

    public function user(): ?User
    {
        return $this->user;
    }

    public function logIn(string $email, #[\SensitiveParameter] string $password, int $now): bool
    {
        $email = strtolower($email);
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM failed_logins WHERE email = ? AND at > ?');
        $count->execute([$email, $now - self::WAIT_SECONDS]);
        if ((int) $count->fetchColumn() >= self::MOST_ATTEMPTS) {
            return false;
        }
        $query = $this->pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $query->execute([$email]);
        $row = $query->fetch();
        // Checks a hash in any case, so that unknown addresses take just as long
        $right = password_verify($password, $row['password_hash'] ?? '$2y$12$kKkVMcRYMizoMdhU7Fdc0.yLA3w7If29Zg6j9eRdt4EhTYvvDInKO');
        if ($row === false || !$right) {
            $this->pdo->prepare('INSERT INTO failed_logins (email, at) VALUES (?, ?)')->execute([$email, $now]);

            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user'] = (int) $row['id'];

        return true;
    }

    public function logOut(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public function checkCsrf(Request $request): void
    {
        if (!hash_equals($this->csrfToken(), $request->text('csrf'))) {
            throw new HttpError(403, 'This form has expired. Please go back and try again.');
        }
    }
}
