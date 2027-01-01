<?php

declare(strict_types=1);

namespace Cms;

use InvalidArgumentException;
use PDO;

final readonly class Article
{
    public function __construct(
        public int $id,
        public int $authorId,
        public string $author,
        public string $title,
        public string $text,
        public bool $published,
        public ?string $picture,
    ) {}
}

final readonly class Articles
{
    private const string SELECT = 'SELECT a.id, a.author_id, u.name AS author, a.title, a.text, a.published, a.picture
        FROM articles a JOIN users u ON u.id = a.author_id';

    public function __construct(private PDO $pdo) {}

    /** @return list<Article> */
    public function published(int $limit = 20): array
    {
        $query = $this->pdo->prepare(self::SELECT . ' WHERE a.published = 1 ORDER BY a.id DESC LIMIT ?');
        $query->bindValue(1, $limit, PDO::PARAM_INT);
        $query->execute();

        return array_map($this->toArticle(...), $query->fetchAll());
    }

    public function find(int $id): ?Article
    {
        $query = $this->pdo->prepare(self::SELECT . ' WHERE a.id = ?');
        $query->execute([$id]);
        $row = $query->fetch();

        return $row === false ? null : $this->toArticle($row);
    }

    public function create(int $authorId, string $title, string $text, ?string $picture): int
    {
        self::check($title, $text);
        $this->pdo->prepare('INSERT INTO articles (author_id, title, text, picture) VALUES (?, ?, ?, ?)')
            ->execute([$authorId, $title, $text, $picture]);

        return (int) $this->pdo->lastInsertId();
    }

    public function change(int $id, string $title, string $text): void
    {
        self::check($title, $text);
        $this->pdo->prepare('UPDATE articles SET title = ?, text = ? WHERE id = ?')->execute([$title, $text, $id]);
    }

    public function publish(int $id): void
    {
        $this->pdo->prepare('UPDATE articles SET published = 1 WHERE id = ?')->execute([$id]);
    }

    private static function check(string $title, string $text): void
    {
        if ($title === '' || mb_strlen($title) > 120) {
            throw new InvalidArgumentException('The title needs 1 to 120 characters.');
        }
        if ($text === '' || mb_strlen($text) > 20_000) {
            throw new InvalidArgumentException('The text needs 1 to 20,000 characters.');
        }
    }

    /** @param array<string, mixed> $row */
    private function toArticle(array $row): Article
    {
        return new Article((int) $row['id'], (int) $row['author_id'], $row['author'], $row['title'], $row['text'], (bool) $row['published'], $row['picture']);
    }
}
