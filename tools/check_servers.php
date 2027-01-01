<?php

declare(strict_types=1);

/** Checks the server settings of Chapters 87 and 88 with the official Docker images: php tools/check_servers.php */
$chapters = str_replace('\\', '/', dirname(__DIR__)) . '/chapters';
$certificate = 'mkdir -p /etc/letsencrypt/live/shop.example && cd /etc/letsencrypt/live/shop.example && apk add -q openssl '
    . '&& openssl req -x509 -newkey rsa:2048 -nodes -keyout privkey.pem -out fullchain.pem -days 1 -subj /CN=shop.example 2>/dev/null';
$modules = 'sed -i -E "s/^#(LoadModule (ssl|proxy|proxy_fcgi|headers|socache_shmcb)_module)/\\1/" /usr/local/apache2/conf/httpd.conf';
$checks = [
    'nginx' => ["$chapters/ch88-infrastructure/shop.nginx.conf:/etc/nginx/conf.d/default.conf", 'nginx:1.29-alpine', "$certificate && nginx -t"],
    'Apache' => ["$chapters/ch88-infrastructure/shop.apache.conf:/shop.conf", 'httpd:2.4-alpine',
        "$certificate && mkdir -p /var/www/shop/current/public && $modules && echo 'Include /shop.conf' >> /usr/local/apache2/conf/httpd.conf && echo 'Listen 443' >> /usr/local/apache2/conf/httpd.conf && httpd -t"],
    'PHP-FPM' => ["$chapters/ch87-scaling/www.example.conf:/usr/local/etc/php-fpm.d/shop.conf", 'php:8.5-fpm-alpine',
        'adduser -D shop && mkdir -p /run/php /var/log/php && php-fpm -t'],
];
$failed = false;
foreach ($checks as $name => [$volume, $image, $command]) {
    $process = proc_open(['docker', 'run', '--rm', '-v', "$volume:ro", '--entrypoint', 'sh', $image, '-c', $command], [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes);
    $output = trim((string) stream_get_contents($pipes[1]));
    $code = proc_close($process);
    $failed = $failed || $code !== 0;
    echo "$name: ", $code === 0 ? 'fine' : "WRONG\n$output", "\n";
}
exit($failed ? 1 : 0);
