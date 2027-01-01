<?php

declare(strict_types=1);

namespace Tasklight;

use DomainException;
use PDO;

/** Everything that one person can do in one company. There is no way to reach another one from here. */
final readonly class Workspace
{
    public function __construct(
        private PDO $pdo,
        private Tenant $tenant,
        private string $user,
        private TenantCache $cache,
        private AuditLog $audit,
        private Queue $queue,
    ) {}

    /** @return list<array{id: int, name: string}> */
    public function projects(): array
    {
        return $this->cache->get('projects', function (): array {
            $query = $this->pdo->prepare('SELECT id, name FROM projects WHERE tenant_id = ? ORDER BY name');
            $query->execute([$this->tenant->id]);

            return $query->fetchAll(PDO::FETCH_ASSOC);
        });
    }

    public function addProject(string $name, int $now): int
    {
        $limit = $this->tenant->plan($now)->maxProjects();
        $this->pdo->beginTransaction();
        try {
            $insert = $this->pdo->prepare('INSERT INTO projects (tenant_id, name)
                SELECT :tenant, :name WHERE (SELECT COUNT(*) FROM projects WHERE tenant_id = :tenant) < :limit');
            $insert->bindValue('tenant', $this->tenant->id, PDO::PARAM_INT);
            $insert->bindValue('name', $name);
            $insert->bindValue('limit', $limit, PDO::PARAM_INT);
            $insert->execute();
            if ($insert->rowCount() === 0) {
                throw new DomainException("Your plan includes $limit projects.");
            }
            $id = (int) $this->pdo->lastInsertId();
            $this->audit->write($this->user, "added project $id", $now);
            $this->queue->add('welcome-mail', ['project' => $id], $now);
            $this->pdo->commit();
        } catch (\Throwable $problem) {
            $this->pdo->rollBack();
            throw $problem;
        }
        $this->cache->forget('projects');

        return $id;
    }

    public function deleteProject(int $id, int $now): bool
    {
        $delete = $this->pdo->prepare('DELETE FROM projects WHERE id = ? AND tenant_id = ?');
        $delete->execute([$id, $this->tenant->id]);
        if ($delete->rowCount() === 0) {
            return false;
        }
        $this->audit->write($this->user, "deleted project $id", $now);
        $this->cache->forget('projects');

        return true;
    }
}
