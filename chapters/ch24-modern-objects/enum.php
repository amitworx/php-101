<?php

declare(strict_types=1);

enum OrderStatus
{
    case New;
    case Paid;
    case Shipped;
    case Cancelled;
}

function mayCancel(OrderStatus $status): bool
{
    return match ($status) {
        OrderStatus::New, OrderStatus::Paid => true,
        OrderStatus::Shipped, OrderStatus::Cancelled => false,
    };
}

var_dump(mayCancel(OrderStatus::Paid));
echo OrderStatus::Shipped->name, "\n";
echo count(OrderStatus::cases()), " possible values\n";
