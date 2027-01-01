<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

$admin = postgres();
$admin->exec("
    CREATE TABLE invoices (id integer PRIMARY KEY, tenant_id integer NOT NULL, total integer NOT NULL);
    INSERT INTO invoices VALUES (1, 100, 799), (2, 100, 250), (3, 200, 99000);

    ALTER TABLE invoices ENABLE ROW LEVEL SECURITY;
    CREATE POLICY only_own ON invoices
        USING (tenant_id = nullif(current_setting('app.tenant', true), '')::integer);
");
$role = 'web_' . bin2hex(random_bytes(4)); // the restricted user of the website
$schema = $admin->query('SELECT current_schema()')->fetchColumn();
$admin->exec("CREATE ROLE $role; GRANT USAGE ON SCHEMA $schema TO $role; GRANT SELECT, INSERT ON invoices TO $role");

function asTenant(PDO $pdo, string $role, ?int $tenant, string $sql): string
{
    $pdo->beginTransaction();
    try {
        $pdo->exec("SET LOCAL ROLE $role");
        $pdo->prepare("SELECT set_config('app.tenant', ?, true)")->execute([(string) $tenant]);

        return json_encode($pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN));
    } catch (PDOException $problem) {
        return 'refused: ' . $problem->getCode();
    } finally {
        $pdo->rollBack();
    }
}

$everything = 'SELECT total FROM invoices ORDER BY id'; // somebody forgot the WHERE
echo 'Tenant 100: ', asTenant($admin, $role, 100, $everything), "\n";
echo 'Tenant 200: ', asTenant($admin, $role, 200, $everything), "\n";
echo 'No tenant:  ', asTenant($admin, $role, null, $everything), "\n";
echo 'Cheating:   ', asTenant($admin, $role, 100, 'INSERT INTO invoices VALUES (4, 200, 1) RETURNING id'), "\n";

$admin->exec("DROP OWNED BY $role; DROP ROLE $role");
