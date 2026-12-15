<?php

declare(strict_types=1);

use TYPO3\CodingStandards\CsFixerConfig;

$config = CsFixerConfig::create();
$config->setCacheFile(__DIR__ . '/../var/cache/.php-cs-fixer.cache');
$config->getFinder()
    ->in([__DIR__ . '/../packages', __DIR__])
    ->ignoreDotFiles(false);

return $config;
