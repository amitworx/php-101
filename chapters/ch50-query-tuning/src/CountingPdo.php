<?php

declare(strict_types=1);

/** A PDO that remembers how many queries it has run. */
final class CountingPdo extends PDO
{
    public int $count = 0;

    public function __construct(string $dsn)
    {
        parent::__construct($dsn, options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $this->setAttribute(PDO::ATTR_STATEMENT_CLASS, [CountingStatement::class, [$this]]);
    }
}

final class CountingStatement extends PDOStatement
{
    protected function __construct(private readonly CountingPdo $pdo) {}

    public function execute(?array $params = null): bool
    {
        $this->pdo->count++;

        return parent::execute($params);
    }
}
