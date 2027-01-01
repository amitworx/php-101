<?php

declare(strict_types=1);

use Cms\{App, ArticleAccess, Articles, Auth, Pictures, Request, View};

if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false; // the built-in server sends style.css by itself
}
foreach (['Http', 'View', 'ArticleAccess', 'Articles', 'Auth', 'Pictures', 'App'] as $file) {
    require __DIR__ . "/../src/$file.php";
}

$var = getenv('CMS_VAR') ?: __DIR__ . '/../var';
$pdo = new PDO("sqlite:$var/cms.db", options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$auth = new Auth($pdo);
$view = new View(__DIR__ . '/../templates', ['user' => $auth->user(), 'csrf' => $auth->csrfToken()]);

new App($auth, new Articles($pdo), new ArticleAccess(), new Pictures("$var/pictures"), $view)
    ->handle(Request::fromGlobals())
    ->send();
