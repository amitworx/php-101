<?php

declare(strict_types=1);

enum Permission
{
    case WriteArticle;
    case PublishArticle;
    case SeeInvoices;
    case ManageUsers;
}

enum Role
{
    case Author;
    case Editor;
    case Accountant;
    case Admin;

    /** @return list<Permission> */
    public function permissions(): array
    {
        return match ($this) {
            self::Author => [Permission::WriteArticle],
            self::Editor => [Permission::WriteArticle, Permission::PublishArticle],
            self::Accountant => [Permission::SeeInvoices],
            self::Admin => Permission::cases(),
        };
    }
}

final readonly class User
{
    /** @param list<Role> $roles */
    public function __construct(public int $id, public string $name, private array $roles = []) {}

    public function can(Permission $permission): bool
    {
        return array_any($this->roles, fn (Role $role): bool => in_array($permission, $role->permissions(), true));
    }
}

$users = [
    new User(1, 'Asha', [Role::Author, Role::Accountant]),
    new User(2, 'Ben', [Role::Editor]),
    new User(3, 'Cleo'),
];
foreach ($users as $user) {
    $can = array_filter(Permission::cases(), $user->can(...));
    echo $user->name, ': ', implode(', ', array_column($can, 'name')) ?: 'nothing', "\n";
}
