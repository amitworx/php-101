<?php

declare(strict_types=1);

final readonly class Inbox
{
    public function __construct(private PDO $pdo) {}

    /**
     * Handles each event once, in one transaction with its effects.
     *
     * @param callable(array<string, mixed>): void $handler
     */
    public function handle(string $body, callable $handler): bool
    {
        $event = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        $this->pdo->beginTransaction();
        try {
            $insert = $this->pdo->prepare('INSERT INTO inbox (event_id) VALUES (?) ON CONFLICT DO NOTHING');
            $insert->execute([$event['id']]);
            $isNew = $insert->rowCount() === 1;
            if ($isNew) {
                $handler($event);
            }
            $this->pdo->commit();

            return $isNew;
        } catch (Throwable $problem) {
            $this->pdo->rollBack();
            throw $problem;
        }
    }
}
