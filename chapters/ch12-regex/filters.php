<?php

declare(strict_types=1);

var_dump(filter_var('asha@example.com', FILTER_VALIDATE_EMAIL));
var_dump(filter_var('asha@', FILTER_VALIDATE_EMAIL));
var_dump(filter_var('https://example.com/a?b=1', FILTER_VALIDATE_URL));
var_dump(ctype_digit('20270115'));
