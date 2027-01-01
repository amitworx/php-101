<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../vendor/autoload.php';

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;

#[ORM\Entity]
#[ORM\Table(name: 'customers')]
class Customer
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    /** @var Collection<int, Order> */
    #[ORM\OneToMany(targetEntity: Order::class, mappedBy: 'customer', cascade: ['persist'])]
    private Collection $orders;

    public function __construct(
        #[ORM\Column] public readonly string $name,
        #[ORM\Column] public private(set) string $city,
    ) {
        $this->orders = new ArrayCollection();
    }

    public function moveTo(string $city): void
    {
        $this->city = $city;
    }

    public function order(int $total): Order
    {
        if ($total <= 0) {
            throw new DomainException('An order needs a total.');
        }
        $this->orders->add($order = new Order($this, $total));

        return $order;
    }

    public function owes(): int
    {
        return $this->orders->reduce(fn (int $sum, Order $o): int => $sum + ($o->paid ? 0 : $o->total), 0);
    }
}

#[ORM\Entity]
#[ORM\Table(name: 'orders')]
class Order
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    #[ORM\Column]
    public private(set) bool $paid = false;

    public function __construct(
        #[ORM\ManyToOne(inversedBy: 'orders'), ORM\JoinColumn(nullable: false)]
        public readonly Customer $customer,
        #[ORM\Column] public readonly int $total,
    ) {}

    public function pay(): void
    {
        $this->paid = true;
    }
}

function entityManager(): EntityManager
{
    $config = ORMSetup::createAttributeMetadataConfig([__DIR__], isDevMode: true);
    $config->enableNativeLazyObjects(true);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $manager = new EntityManager($connection, $config);
    new SchemaTool($manager)->createSchema([
        $manager->getClassMetadata(Customer::class),
        $manager->getClassMetadata(Order::class),
    ]);

    return $manager;
}
