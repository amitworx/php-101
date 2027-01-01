<?php

var_dump(filter_var('42', FILTER_VALIDATE_INT));
var_dump(filter_var('42 rupees', FILTER_VALIDATE_INT));
var_dump(filter_var('3.5', FILTER_VALIDATE_FLOAT));
