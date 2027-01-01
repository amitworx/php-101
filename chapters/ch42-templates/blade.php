<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;

$cache = sys_get_temp_dir() . '/php101-blade-' . getmypid();
mkdir($cache);

$files = new Filesystem();
$engines = new EngineResolver();
$engines->register('blade', fn () => new CompilerEngine(new BladeCompiler($files, $cache)));
$blade = new Factory($engines, new FileViewFinder($files, [__DIR__ . '/templates'], ['blade.php']), new Dispatcher());

echo $blade->make('products', ['products' => [
    ['name' => 'Lamp "Luna"', 'price' => 1799],
    ['name' => '<script>alert(1)</script>', 'price' => 1],
]])->render();

$files->deleteDirectory($cache);
