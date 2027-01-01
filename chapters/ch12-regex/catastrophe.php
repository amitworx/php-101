<?php

declare(strict_types=1);

ini_set('pcre.jit', '0');
$text = str_repeat('a', 40) . '!';

var_dump(preg_match('/\A(a+)+\z/', $text));
echo preg_last_error_msg(), "\n";

var_dump(preg_match('/\Aa+\z/', $text));
