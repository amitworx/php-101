<?php

ini_set('memory_limit', '64M');
echo 'Memory limit: ', ini_get('memory_limit'), "\n";

ini_set('display_errors', '1');
error_reporting(E_ALL);
echo 'Showing errors: ', ini_get('display_errors') ? 'yes' : 'no', "\n";
