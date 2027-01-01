<?php

declare(strict_types=1);

namespace Tasklight;

use PDO;

final readonly class Subscriptions
{
    public function __construct(private PDO $pdo) {}

    /** Called by the webhook, after its signature has been checked. */
    public function paid(string $eventId, int $tenantId, Plan $plan, int $until): bool
    {
        $this->pdo->beginTransaction();
        try {
            $event = $this->pdo->prepare('INSERT INTO billing_events (id) VALUES (?) ON CONFLICT DO NOTHING');
            $event->execute([$eventId]);
            $isNew = $event->rowCount() === 1;
            if ($isNew) {
                // Webhooks can overtake each other, so an older one must not shorten the time
                $this->pdo->prepare('UPDATE tenants SET plan = :plan, paid_until = :until WHERE id = :id AND (paid_until IS NULL OR paid_until < :until)')
                    ->execute(['plan' => $plan->value, 'until' => $until, 'id' => $tenantId]);
            }
            $this->pdo->commit();

            return $isNew;
        } catch (\Throwable $problem) {
            $this->pdo->rollBack();
            throw $problem;
        }
    }
}
