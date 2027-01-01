<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../../vendor/autoload.php';
foreach (['Tenant', 'TenantCache', 'AuditLog', 'Queue', 'Subscriptions', 'Workspace'] as $file) {
    require_once __DIR__ . "/$file.php";
}
