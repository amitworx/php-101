<?php

declare(strict_types=1);

function shippingNote(bool $isPaid, int $items, ?string $address): string
{
    if ($isPaid) {
        if ($items > 0) {
            if ($address !== null) {
                return "Send $items items to $address.";
            } else {
                return 'Ask for the address.';
            }
        } else {
            return 'The order is empty.';
        }
    } else {
        return 'Wait for the payment.';
    }
}

echo shippingNote(true, 3, 'Lake Road 4'), "\n";
