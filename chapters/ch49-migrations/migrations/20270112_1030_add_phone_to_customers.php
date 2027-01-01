<?php

declare(strict_types=1);

return [
    'up' => 'ALTER TABLE customers ADD COLUMN phone TEXT',
    'down' => 'ALTER TABLE customers DROP COLUMN phone',
];
