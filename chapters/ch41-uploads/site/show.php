<?php

declare(strict_types=1);

$file = $_FILES['photo'];
$file['tmp_name'] = is_uploaded_file($file['tmp_name']) ? '(a temporary file)' : '';
print_r($file);
