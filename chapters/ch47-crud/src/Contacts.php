<?php

declare(strict_types=1);

final class ContactChanged extends RuntimeException {}

final readonly class Contacts
{
    private const string COLUMNS = 'id, name, email, city, version';

    public function __construct(private PDO $pdo) {}

    public function create(Contact $contact): Contact
    {
        $this->pdo->prepare('INSERT INTO contacts (name, email, city) VALUES (?, ?, ?)')
            ->execute([$contact->name, $contact->email, $contact->city]);

        return $this->find((int) $this->pdo->lastInsertId())
            ?? throw new LogicException('The new contact has disappeared.');
    }

    public function find(int $id): ?Contact
    {
        $query = $this->pdo->prepare('SELECT ' . self::COLUMNS . ' FROM contacts WHERE id = ? AND deleted_at IS NULL');
        $query->execute([$id]);
        $row = $query->fetch();

        return $row === false ? null : new Contact(...$row);
    }

    public function update(Contact $contact): void
    {
        $query = $this->pdo->prepare('
            UPDATE contacts SET name = :name, email = :email, city = :city, version = version + 1
            WHERE id = :id AND version = :version AND deleted_at IS NULL
        ');
        $query->execute((array) $contact);
        if ($query->rowCount() === 0) {
            throw new ContactChanged('Somebody else has changed this contact in the meantime.');
        }
    }

    public function delete(int $id): bool
    {
        $query = $this->pdo->prepare('UPDATE contacts SET deleted_at = ? WHERE id = ? AND deleted_at IS NULL');
        $query->execute([gmdate('Y-m-d H:i:s'), $id]);

        return $query->rowCount() === 1;
    }
}
