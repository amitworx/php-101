<?php

declare(strict_types=1);

return new PhpCsFixer\Config()
    ->setFinder(PhpCsFixer\Finder::create()->in(__DIR__))
    ->setRiskyAllowed(true)
    ->setUnsupportedPhpVersionAllowed(true)
    ->setRules([
        '@PER-CS' => true,
        'declare_strict_types' => true,
        'ordered_imports' => true,
        'no_unused_imports' => true,
    ]);
