<?php

// Usage: php bin/setup.php [folder]. It prints the passwords only once.
declare(strict_types=1);

$var = $argv[1] ?? __DIR__ . '/../var';
is_dir("$var/pictures") || mkdir("$var/pictures", 0o770, recursive: true);
$pdo = new PDO("sqlite:$var/cms.db");
$pdo->exec("CREATE TABLE users (id INTEGER PRIMARY KEY, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL, role TEXT NOT NULL CHECK (role IN ('author', 'editor')));
    CREATE TABLE articles (id INTEGER PRIMARY KEY, author_id INTEGER NOT NULL REFERENCES users (id),
        title TEXT NOT NULL, text TEXT NOT NULL, published INTEGER NOT NULL DEFAULT 0, picture TEXT);
    CREATE TABLE failed_logins (email TEXT NOT NULL, at INTEGER NOT NULL);
    CREATE INDEX failed_logins_email ON failed_logins (email, at)");

$add = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
foreach ([['Asha', 'author'], ['Ben', 'author'], ['Cleo', 'editor']] as [$name, $role]) {
    $password = getenv('CMS_TEST_PASSWORD') ?: bin2hex(random_bytes(8));
    $email = strtolower($name) . '@example.com';
    $add->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    echo "$email ($role): $password\n";
}
