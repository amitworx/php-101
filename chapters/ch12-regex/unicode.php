<?php

declare(strict_types=1);

$name = 'Élodie Šimek';

echo preg_match_all('/\w+/', $name, $m), ' parts: ', json_encode($m[0]), "\n";
echo preg_match_all('/\p{L}+/u', $name, $m), ' parts: ', json_encode($m[0], JSON_UNESCAPED_UNICODE), "\n";
