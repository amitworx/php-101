<?php

declare(strict_types=1);

echo "Hello!\n";
flush();
ob_flush();
flush();
header('X-Late: yes');
