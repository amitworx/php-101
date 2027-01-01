<?php

declare(strict_types=1);

$key = $_SERVER['HTTP_IDEMPOTENCY_KEY'] ?? null;
$book = body();
$hash = hash('sha256', json_encode($book));

if ($key !== null) {
    $query = $pdo->prepare('SELECT hash, answer FROM idempotency WHERE key = ?');
    $query->execute([$key]);
    if ($known = $query->fetch()) {
        if (!hash_equals($known['hash'], $hash)) {
            reply(422, ['error' => 'This key was already used for a different request.']);
        }
        $old = json_decode($known['answer'], true);
        reply(201, $old, ['Location' => "/v1/books/{$old['id']}", 'Idempotent-Replay' => 'true']);
    }
}

$pdo->beginTransaction();
$pdo->prepare('INSERT INTO books (title, price) VALUES (?, ?)')->execute([$book['title'], $book['price']]);
$new = ['id' => (int) $pdo->lastInsertId(), 'title' => $book['title'], 'price' => $book['price']];
if ($key !== null) {
    $pdo->prepare('INSERT INTO idempotency (key, hash, answer) VALUES (?, ?, ?)')
        ->execute([$key, $hash, json_encode($new)]);
}
$pdo->commit();
reply(201, $new, ['Location' => "/v1/books/{$new['id']}"]);
