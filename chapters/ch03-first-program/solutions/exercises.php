<?php

// 1. Two statements, two lines.
ob_start();
echo "Nisha\n";
echo "Pune\n";
assert(ob_get_clean() === "Nisha\nPune\n");

// 2. The first line has no semicolon, so PHP complains about the second.

// 3. In your script, use $argv itself. Here we pretend someone typed 5.
$argv = ['seconds.php', '5'];
$minutes = $argv[1] ?? 1;
assert($minutes * 60 === 300);

// 4. The second price is half of the first.
$large = 80;
ob_start();
?>
<h1>Juice</h1>
<p>Large: <?= $large ?></p>
<p>Small: <?= $large / 2 ?></p>
<?php
assert(str_contains(ob_get_clean(), 'Small: 40'));

echo "All checks passed.\n";
