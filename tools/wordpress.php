<?php

declare(strict_types=1);

/**
 * A real WordPress in Docker, for the plugins of Chapters 78 and 97.
 *
 *     php tools/wordpress.php start
 *     php tools/wordpress.php check ch78-wordpress
 *     php tools/wordpress.php stop
 */
$compose = 'docker compose -f "' . __DIR__ . '/wordpress.compose.yml"';
$run = function (string $command, bool $quiet = false): int {
    $process = proc_open($command, $quiet ? [1 => ['null'], 2 => ['null']] : [], $pipes);

    return proc_close($process);
};
$wp = fn (string $command, bool $quiet = false): int => $run("$compose run --rm --quiet-pull wpcli wp $command", $quiet);

switch ($argv[1] ?? '') {
    case 'start':
        $run("$compose up -d --wait");
        for ($i = 0; $i < 30 && $wp('core version', quiet: true) !== 0; $i++) {
            sleep(1);
        }
        // The site is only reachable from this computer. Please choose another password for anything real.
        $password = bin2hex(random_bytes(8));
        if ($wp('core is-installed', quiet: true) !== 0) {
            $wp("core install --url=http://127.0.0.1:8091 --title=Book --admin_user=admin --admin_password=$password --admin_email=admin@example.com --skip-email");
            echo "Log in at http://127.0.0.1:8091/wp-admin with admin and $password\n";
        }
        foreach (['open-today', 'event-list'] as $plugin) {
            $wp("plugin activate $plugin", quiet: true);
        }
        break;
    case 'check':
        $chapter = basename($argv[2] ?? 'ch78-wordpress');
        exit($wp("eval-file /chapters/$chapter/app/check.php"));
    case 'stop':
        $run("$compose down -v");
        break;
    default:
        echo "Please say start, check or stop.\n";
}
