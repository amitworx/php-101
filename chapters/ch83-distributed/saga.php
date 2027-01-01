<?php

declare(strict_types=1);

final class Saga
{
    /** @var list<array{string, Closure, Closure}> */
    private array $steps = [];

    public function step(string $name, Closure $do, Closure $undo): self
    {
        $this->steps[] = [$name, $do, $undo];

        return $this;
    }

    public function run(): bool
    {
        $finished = [];
        foreach ($this->steps as [$name, $do, $undo]) {
            try {
                $do();
                echo "  $name: ok\n";
                $finished[] = [$name, $undo];
            } catch (RuntimeException $problem) {
                echo "  $name: {$problem->getMessage()}\n";
                foreach (array_reverse($finished) as [$undoName, $undo]) {
                    $undo();
                    echo "  undo \"$undoName\"\n";
                }

                return false;
            }
        }

        return true;
    }
}

$stock = 5;
$paid = 0;
$order = fn (bool $courierWorks): Saga => new Saga()
    ->step('reserve stock', function () use (&$stock): void { $stock--; }, function () use (&$stock): void { $stock++; })
    ->step('charge the card', function () use (&$paid): void { $paid += 799; }, function () use (&$paid): void { $paid -= 799; })
    ->step('book the courier', fn () => $courierWorks || throw new RuntimeException('no courier today'), fn () => null);

echo "First order:\n";
$order(true)->run();
echo "Second order:\n";
$order(false)->run();
echo "Stock: $stock, paid: $paid\n";
