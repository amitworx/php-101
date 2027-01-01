<?php

declare(strict_types=1);

namespace Shop\Billing {
    final class Address
    {
        public function __construct(public string $taxNumber) {}
    }
}

namespace Shop\Shipping {
    final class Address
    {
        public function __construct(public string $street) {}
    }
}

namespace {
    $invoiceTo = new Shop\Billing\Address('GST-1234');
    $sendTo = new Shop\Shipping\Address('Lake Road 4');

    echo $invoiceTo::class, "\n", $sendTo::class, "\n";
}
