<?php

declare(strict_types=1);

namespace Tasklight\Tests;

use DomainException;
use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Tasklight\{AuditLog, Plan, Queue, Subscriptions, TenantCache, Tenants, Worker, Workspace};

require_once __DIR__ . '/../src/all.php';

final class TasklightTest extends TestCase
{
    private const int NOW = 1_800_000_000;
    private const int DAY = 86400;

    private PDO $pdo;
    private Tenants $tenants;
    private ArrayAdapter $cache;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec((string) file_get_contents(__DIR__ . '/../schema.sql'));
        $this->pdo->exec("INSERT INTO tenants (id, slug) VALUES (1, 'one'), (2, 'two')");
        $this->tenants = new Tenants($this->pdo);
        $this->cache = new ArrayAdapter();
    }

    public function testEveryQueryMentionsTheTenant(): void
    {
        $forgotten = [];
        foreach (glob(__DIR__ . '/../src/*.php') ?: [] as $file) {
            preg_match_all("/'((?:SELECT|INSERT|UPDATE|DELETE)\b[^']*\b(?:projects|jobs|audit_log)\b[^']*)'/", (string) file_get_contents($file), $queries);
            foreach ($queries[1] as $query) {
                if (!str_contains($query, 'tenant_id')) {
                    $forgotten[] = basename($file) . ": $query";
                }
            }
        }

        self::assertSame([], $forgotten);
    }

    public function testTenantsDoNotSeeEachOtherNotEvenThroughTheCache(): void
    {
        $id = $this->open(1)->addProject('Secret', self::NOW);

        self::assertCount(1, $this->open(1)->projects());
        self::assertSame([], $this->open(2)->projects());
        self::assertFalse($this->open(2)->deleteProject($id, self::NOW));
        self::assertCount(1, $this->open(1)->projects());
    }

    public function testOnlyKnownAddressesLeadSomewhere(): void
    {
        self::assertSame(1, $this->tenants->fromHost('ONE.tasklight.example')?->id);
        foreach (['three.tasklight.example', 'tasklight.example', 'one.evil.example', 'one.tasklight.example.evil.example'] as $host) {
            self::assertNull($this->tenants->fromHost($host), $host);
        }
    }

    public function testThePlanLimitsTheProjects(): void
    {
        $this->open(1)->addProject('A', self::NOW);
        $this->open(1)->addProject('B', self::NOW);
        new Subscriptions($this->pdo)->paid('evt_1', 1, Plan::Team, self::NOW + 30 * self::DAY);
        $this->open(1)->addProject('C', self::NOW);

        $this->expectException(DomainException::class);
        $this->open(1)->addProject('D', self::NOW + 60 * self::DAY);
    }

    public function testOldWebhooksDoNotShortenTheSubscription(): void
    {
        $subscriptions = new Subscriptions($this->pdo);
        self::assertTrue($subscriptions->paid('evt_2', 1, Plan::Team, self::NOW + 60 * self::DAY));
        self::assertTrue($subscriptions->paid('evt_1', 1, Plan::Team, self::NOW + 30 * self::DAY));
        self::assertFalse($subscriptions->paid('evt_2', 1, Plan::Team, self::NOW + 90 * self::DAY));

        self::assertSame(Plan::Team, $this->tenants->byId(1)?->plan(self::NOW + 60 * self::DAY));
        self::assertSame(Plan::Free, $this->tenants->byId(1)?->plan(self::NOW + 68 * self::DAY));
    }

    public function testJobsAreRepeatedLaterAndGivenUpInTheEnd(): void
    {
        $this->open(1)->addProject('A', self::NOW);
        $worker = new Worker($this->pdo, $this->tenants, ['welcome-mail' => fn () => throw new RuntimeException('no mail server')]);

        self::assertSame('one: welcome-mail failed, no mail server', $worker->runOne(self::NOW));
        self::assertNull($worker->runOne(self::NOW + 59));
        self::assertNotNull($worker->runOne(self::NOW + 60));
        self::assertNotNull($worker->runOne(self::NOW + 1000));
        self::assertNull($worker->runOne(self::NOW + 9999));
    }

    public function testTheAuditLogNoticesARemovedEntry(): void
    {
        foreach (['A', 'B'] as $name) {
            $this->open(1)->addProject($name, self::NOW);
        }
        $log = new AuditLog($this->pdo, $this->tenants->byId(1), 'key');
        self::assertTrue($log->isUntouched());

        $this->pdo->exec('DELETE FROM audit_log WHERE id = 1');

        self::assertFalse($log->isUntouched());
    }

    private function open(int $tenantId): Workspace
    {
        $tenant = $this->tenants->byId($tenantId);

        return new Workspace($this->pdo, $tenant, 'somebody', new TenantCache($this->cache, $tenant), new AuditLog($this->pdo, $tenant, 'key'), new Queue($this->pdo, $tenant));
    }
}
