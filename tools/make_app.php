<?php

declare(strict_types=1);

/**
 * Creates the Laravel or Symfony application of Chapters 73 to 76 in the folder apps/.
 * The framework comes fresh from Composer. Then our own files are copied over it.
 *
 *     php tools/make_app.php laravel
 *     php tools/make_app.php symfony
 */
$apps = [
    'laravel' => [
        'skeleton' => 'laravel/laravel:^13.0',
        'packages' => [],
        'files' => ['ch73-laravel/app', 'ch74-laravel-app/app'],
    ],
    'symfony' => [
        'skeleton' => 'symfony/skeleton:^8.2',
        'packages' => ['symfony/twig-bundle', 'symfony/orm-pack', 'symfony/form', 'symfony/validator',
            'symfony/security-bundle', 'symfony/security-csrf', 'symfony/messenger', 'symfony/monolog-bundle'],
        'dev' => ['symfony/test-pack'],
        'files' => ['ch75-symfony/app', 'ch76-symfony-app/app'],
    ],
];

$name = $argv[1] ?? '';
$app = $apps[$name] ?? exit('Please say laravel or symfony.' . PHP_EOL);
$root = dirname(__DIR__);
$target = "$root/apps/$name";

$run = function (string $command, string $folder): void {
    echo "> $command\n";
    $process = proc_open($command, [], $pipes, $folder);
    if (proc_close($process) !== 0) {
        exit("This command failed: $command\n");
    }
};

if (!is_file("$target/ready.txt")) {
    is_dir("$root/apps") || mkdir("$root/apps");
    is_dir("$target/vendor") || $run("composer create-project \"{$app['skeleton']}\" $name --no-interaction --no-progress --quiet", "$root/apps");
    if ($app['packages'] !== []) {
        $run('composer config extra.symfony.allow-contrib false', $target);
        $run('composer require --no-interaction --no-progress --quiet ' . implode(' ', $app['packages']), $target);
        $run('composer require --dev --no-interaction --no-progress --quiet ' . implode(' ', $app['dev']), $target);
    }
    // The example tests expect the welcome page, and our pages replace it.
    foreach (glob("$target/tests/*/ExampleTest.php") ?: [] as $example) {
        unlink($example);
    }
    touch("$target/ready.txt");
}

foreach ($app['files'] as $folder) {
    $source = "$root/chapters/$folder";
    if (!is_dir($source)) {
        continue;
    }
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        $path = "$target/" . substr($file->getPathname(), strlen($source) + 1);
        is_dir(dirname($path)) || mkdir(dirname($path), recursive: true);
        copy($file->getPathname(), $path);
    }
}

if ($name === 'laravel') {
    // routes/web.php loads one file for each chapter.
    $routes = "<?php\n\nrequire __DIR__ . '/tea.php';\n";
    $routes .= is_file("$target/routes/tickets.php") ? "require __DIR__ . '/tickets.php';\n" : '';
    file_put_contents("$target/routes/web.php", $routes);
    $run('php artisan migrate --force --quiet', $target);
}
if ($name === 'symfony' && !str_contains((string) file_get_contents("$target/.env"), 'DEMO_PASSWORD_HASH')) {
    // SQLite, so that no database server is needed. The password of all three people is "rooms".
    $hash = str_replace('$', '\\$', password_hash('rooms', PASSWORD_BCRYPT));
    file_put_contents("$target/.env", "\nDATABASE_URL=\"sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db\"\nDEMO_PASSWORD_HASH=\"$hash\"\n", FILE_APPEND);
}
if ($name === 'symfony') {
    $file = "$target/config/packages/doctrine.yaml";
    $yaml = (string) file_get_contents($file);
    if (!str_contains($yaml, 'use_schema_editor_api')) {
        file_put_contents($file, (string) preg_replace('/^    orm:\R/m', "    orm:\n        use_schema_editor_api: true\n", $yaml, 1));
    }
    $run('php bin/console doctrine:schema:update --force --quiet', $target);
}
echo "The application is in apps/$name\n";
