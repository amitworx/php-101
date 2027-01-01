<?php

declare(strict_types=1);

final readonly class ContactSearch
{
    public function __construct(private PDO $pdo) {}

    /** @return array{total: int, rows: list<array<string, mixed>>} */
    public function find(
        string $words = '',
        string $city = '',
        string $sort = 'name',
        int $page = 1,
        int $perPage = 20,
    ): array {
        $where = ['deleted_at IS NULL'];
        $values = [];

        if ($words !== '') {
            $where[] = "(name LIKE :words ESCAPE '!' OR email LIKE :words2 ESCAPE '!')";
            $pattern = '%' . strtr($words, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $values += ['words' => $pattern, 'words2' => $pattern];
        }
        if ($city !== '') {
            $where[] = 'city = :city';
            $values['city'] = $city;
        }
        $filter = implode(' AND ', $where);
        $order = match ($sort) {
            'city' => 'city, name, id',
            '-name' => 'name DESC, id DESC',
            default => 'name, id',
        };

        $count = $this->pdo->prepare("SELECT COUNT(*) FROM contacts WHERE $filter");
        $count->execute($values);

        $query = $this->pdo->prepare(
            "SELECT id, name, city FROM contacts WHERE $filter ORDER BY $order LIMIT :limit OFFSET :offset",
        );
        foreach ($values as $name => $value) {
            $query->bindValue($name, $value);
        }
        $perPage = max(1, min(100, $perPage));
        $query->bindValue('limit', $perPage, PDO::PARAM_INT);
        $query->bindValue('offset', (max(1, $page) - 1) * $perPage, PDO::PARAM_INT);
        $query->execute();

        return ['total' => (int) $count->fetchColumn(), 'rows' => $query->fetchAll()];
    }
}
