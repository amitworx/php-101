<?php

declare(strict_types=1);

// 1. A table memberships (tenant_id, user_id, role) with both IDs as the key.
final readonly class Membership
{
    public function __construct(private PDO $pdo) {}

    public function role(int $tenantId, int $userId): ?string
    {
        $query = $this->pdo->prepare('SELECT role FROM memberships WHERE tenant_id = ? AND user_id = ?');
        $query->execute([$tenantId, $userId]);

        return $query->fetchColumn() ?: null;
    }
}
$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE memberships (tenant_id INTEGER, user_id INTEGER, role TEXT, PRIMARY KEY (tenant_id, user_id));
    INSERT INTO memberships VALUES (1, 10, 'owner'), (2, 10, 'guest')");
$membership = new Membership($pdo);
assert($membership->role(1, 10) === 'owner' && $membership->role(2, 10) === 'guest' && $membership->role(1, 11) === null);

// 2. The number belongs in the enum: Plan::requestsPerMinute(). Count in Redis with the key "rate.{tenant}.{minute}",
//    INCR and EXPIRE, as in Chapter 62.

// 3. Ask the database which tables have a tenant_id, and compare that with the list in the export.
/**
 * @param list<string> $exported
 * @return list<string>
 */
function missingInExport(PDO $pdo, array $exported): array
{
    $tables = $pdo->query("SELECT m.name FROM sqlite_schema m JOIN pragma_table_info(m.name) c ON c.name = 'tenant_id'
        WHERE m.type = 'table' ORDER BY m.name")->fetchAll(PDO::FETCH_COLUMN);

    return array_values(array_diff($tables, $exported));
}
$pdo->exec('CREATE TABLE projects (id INTEGER, tenant_id INTEGER); CREATE TABLE settings (name TEXT)');
assert(missingInExport($pdo, ['projects']) === ['memberships']);

// 4. Delete nothing. All 30 can still be read and exported, but new ones can't be added until there are fewer
//    than two. Say so before the change, and let them choose which ones stay editable. Our addProject does
//    exactly that already.

echo "All checks passed.\n";
