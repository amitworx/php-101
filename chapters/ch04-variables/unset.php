<?php

$note = 'Call the plumber';
var_dump(isset($note));

unset($note);
var_dump(isset($note));

echo $note ?? 'No note', "\n";
