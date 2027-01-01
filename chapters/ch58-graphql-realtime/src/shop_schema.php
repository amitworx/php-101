<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/ShopData.php';

use GraphQL\Deferred;
use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use GraphQL\Type\Schema;

function shopSchema(ShopData $data): Schema
{
    $customer = new ObjectType([
        'name' => 'Customer',
        'fields' => [
            'name' => Type::nonNull(Type::string()),
            'email' => [
                'type' => Type::string(),
                'resolve' => fn (array $customer, array $args, ?array $user): ?string
                    => $user !== null && ($user['admin'] || $user['id'] === $customer['id']) ? $customer['email'] : null,
            ],
        ],
    ]);
    $order = new ObjectType([
        'name' => 'Order',
        'fields' => [
            'id' => Type::nonNull(Type::id()),
            'total' => Type::nonNull(Type::int()),
            'customer' => [
                'type' => Type::nonNull($customer),
                'resolve' => function (array $order) use ($data): Deferred {
                    $data->wantCustomer($order['customer_id']);

                    return new Deferred(fn (): array => $data->customer($order['customer_id']));
                },
            ],
        ],
    ]);

    return new Schema(['query' => new ObjectType([
        'name' => 'Query',
        'fields' => [
            'orders' => [
                'type' => Type::nonNull(Type::listOf(Type::nonNull($order))),
                'args' => ['first' => ['type' => Type::int(), 'defaultValue' => 10]],
                'resolve' => fn ($root, array $args, ?array $user): array
                    => $data->orders($user ?? throw new UserError('Please log in.'), min(50, $args['first'])),
            ],
        ],
    ])]);
}
