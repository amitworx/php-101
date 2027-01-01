<?php

declare(strict_types=1);

$name = (string) ($_GET['name'] ?? 'stranger');
?>
<h1>Hello <?= htmlspecialchars($name) ?>!</h1>
