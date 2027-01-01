<?php

declare(strict_types=1);

require __DIR__ . '/app/src/all.php';

use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Tasklight\{AuditLog, Plan, Queue, Subscriptions, TenantCache, Tenants, Worker, Workspace};

$pdo = new PDO('sqlite::memory:');
$pdo->exec(file_get_contents(__DIR__ . '/app/schema.sql'));
$pdo->exec("INSERT INTO tenants (id, slug) VALUES (1, 'asha-design'), (2, 'bens-bakery')");
$tenants = new Tenants($pdo);
$cache = new ArrayAdapter();
$now = 1_800_000_000;

$open = function (string $host, string $user) use ($pdo, $tenants, $cache): Workspace {
    $tenant = $tenants->fromHost($host) ?? throw new RuntimeException("Nobody lives at $host.");

    return new Workspace($pdo, $tenant, $user, new TenantCache($cache, $tenant), new AuditLog($pdo, $tenant, 'secret key'), new Queue($pdo, $tenant));
};
$names = fn (Workspace $workspace): string => implode(', ', array_column($workspace->projects(), 'name')) ?: '(none)';

$asha = $open('asha-design.tasklight.example', 'asha');
$ben = $open('bens-bakery.tasklight.example', 'ben');
$website = $asha->addProject('Website', $now);
$asha->addProject('Logo', $now);
$ben->addProject('Website', $now);
echo 'Asha: ', $names($asha), ' | Ben: ', $names($ben), "\n";
echo "Ben deletes Asha's project: ", $ben->deleteProject($website, $now) ? 'done' : 'there is no such project', "\n";

try {
    $asha->addProject('Shop', $now);
} catch (DomainException $problem) {
    echo $problem->getMessage(), "\n";
}
new Subscriptions($pdo)->paid('evt_1', 1, Plan::Team, $now + 30 * 86400);
$open('asha-design.tasklight.example', 'asha')->addProject('Shop', $now);
echo 'After the upgrade: ', $names($asha), "\n";
foreach ([30, 35, 40] as $days) {
    $tenant = $tenants->byId(1);
    echo "Day $days: ", $tenant->plan($now + $days * 86400)->value, $tenant->shouldBeReminded($now + $days * 86400) ? ', with a reminder' : '', "\n";
}

$worker = new Worker($pdo, $tenants, ['welcome-mail' => function (): void {}]);
while ($news = $worker->runOne($now)) {
    echo "$news\n";
}

$audit = new AuditLog($pdo, $tenants->byId(1), 'secret key');
echo 'The log is ', $audit->isUntouched() ? 'untouched' : 'changed', "\n";
$pdo->exec("UPDATE audit_log SET who = 'ben' WHERE id = 1");
echo 'Now it is ', $audit->isUntouched() ? 'untouched' : 'changed', "\n";
