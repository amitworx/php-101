<?php

declare(strict_types=1);

// Gives Rector a small old file, and shows what it makes of it.
$folder = sys_get_temp_dir() . '/rector-' . bin2hex(random_bytes(4));
mkdir("$folder/src", recursive: true);
file_put_contents("$folder/src/Customer.php", <<<'PHP'
    <?php

    class Customer
    {
        private $name;

        public function __construct(string $name, Address $address = null)
        {
            $this->name = $name;
        }

        public function isVip()
        {
            return strpos($this->name, 'VIP') === 0;
        }
    }

    PHP);
file_put_contents("$folder/rector.php", '<?php return Rector\Config\RectorConfig::configure()->withPhpSets(php84: true);');

exec(implode(' ', array_map(escapeshellarg(...), [
    PHP_BINARY, __DIR__ . '/../../vendor/bin/rector', 'process', "$folder/src", "--config=$folder/rector.php", '--no-progress-bar', '--no-diffs', '--clear-cache',
])), $output, $code);
echo $code === 0 ? file_get_contents("$folder/src/Customer.php") : implode("\n", $output);
