<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Database;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Schema\Blueprint;

/**
 * @property int $id
 * @property string $name
 * @property string $city
 * @property Collection<int, Order> $orders
 */
class Customer extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'city'];

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

/**
 * @property int $total
 * @property Customer $customer
 */
class Order extends Model
{
    public $timestamps = false;
    protected $fillable = ['total', 'paid'];
    protected $casts = ['paid' => 'boolean'];

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}

$db = new Database();
$db->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
$db->setAsGlobal();
$db->bootEloquent();

Database::schema()->create('customers', function (Blueprint $table): void {
    $table->id();
    $table->string('name');
    $table->string('city');
});
Database::schema()->create('orders', function (Blueprint $table): void {
    $table->id();
    $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
    $table->integer('total');
    $table->boolean('paid')->default(false);
});
