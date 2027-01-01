<?php

declare(strict_types=1);

final class Node
{
    public ?Node $partner = null;

    public function __construct(public readonly string $name) {}

    public function __destruct()
    {
        echo "  $this->name is gone\n";
    }
}

echo "Alone:\n";
$alone = new Node('Solo');
$alone = null;

echo "A pair that points at each other:\n";
[$romeo, $juliet] = [new Node('Romeo'), new Node('Juliet')];
$romeo->partner = $juliet;
$juliet->partner = $romeo;
$romeo = $juliet = null;
echo "  (nothing has happened yet)\n";
$found = gc_collect_cycles();
echo "  The collector found $found objects\n";
