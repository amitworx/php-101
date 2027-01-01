<?php

declare(strict_types=1);

// The two src files both define Customer, so Eloquent is used here with a class of its own.
require __DIR__ . '/../src/doctrine.php';

use Doctrine\ORM\EntityManager;
use Illuminate\Database\Capsule\Manager as Database;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// 1. In Active Record, the object saves itself. In Data Mapper, the entity manager saves the objects.

// 2. The relation carries the condition along.
class Member extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function unpaid(): HasMany
    {
        return $this->hasMany(Bill::class)->where('paid', false);
    }
}
class Bill extends Model
{
    public $timestamps = false;
    protected $guarded = [];
}
$db = new Database();
$db->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
$db->setAsGlobal();
$db->bootEloquent();
Database::connection()->statement('CREATE TABLE members (id INTEGER PRIMARY KEY, name TEXT)');
Database::connection()->statement('CREATE TABLE bills (id INTEGER PRIMARY KEY, member_id INTEGER, total INTEGER, paid INTEGER)');
$asha = Member::create(['name' => 'Asha']);
Bill::create(['member_id' => $asha->id, 'total' => 100, 'paid' => 1]);
Bill::create(['member_id' => $asha->id, 'total' => 70, 'paid' => 0]);
assert(Member::with('unpaid')->get()->first()->unpaid->sum('total') === 70);

// 3. The database groups and compares.
/** @return list<string> */
function debtors(EntityManager $manager, int $limit): array
{
    return $manager->createQuery('
        SELECT c.name FROM Customer c JOIN c.orders o
        WHERE o.paid = false GROUP BY c.id, c.name HAVING SUM(o.total) > :limit ORDER BY c.name
    ')->setParameter('limit', $limit)->getSingleColumnResult();
}
$manager = entityManager();
foreach (['Ben' => [300, 400], 'Cleo' => [50], 'Dev' => [900]] as $name => $totals) {
    $customer = new Customer($name, 'Pune');
    array_map($customer->order(...), $totals);
    $manager->persist($customer);
}
$manager->flush();
assert(debtors($manager, 500) === ['Ben', 'Dev']);

// 4. 31: one for the orders, and one for the customer of each. Order::with('customer')->get() needs 2.

echo "All checks passed.\n";
