<?php

declare(strict_types=1);

function shippingNote(bool $isPaid, int $items, ?string $address): string
{
    if (!$isPaid) {
        return 'Wait for the payment.';
    }

    if ($items === 0) {
        return 'The order is empty.';
    }

    if ($address === null) {
        return 'Ask for the address.';
    }

    return "Send $items items to $address.";
}

echo shippingNote(true, 3, 'Lake Road 4'), "\n";
echo shippingNote(true, 3, null), "\n";
