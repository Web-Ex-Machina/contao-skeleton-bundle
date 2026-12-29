<?php

declare(strict_types=1);

use Contao\Rector\Set\ContaoSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
        __DIR__ . '/contao',
    ])
    ->withPhpSets(php83: true)
    // Symfony / Doctrine / PHPUnit sets picked from the installed versions
    ->withComposerBased(doctrine: true, phpunit: true, symfony: true)
    // ContaoLevelSetList::UP_TO_CONTAO_5x and the Contao 4 sets still use Rector classes removed in 2.6.2,
    // so the Contao 5 sets are listed one by one
    ->withSets([
        ContaoSetList::CONTAO_50,
        ContaoSetList::CONTAO_51,
        ContaoSetList::CONTAO_53,
        ContaoSetList::ANNOTATIONS_TO_ATTRIBUTES,
        ContaoSetList::FQCN,
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        privatization: true,
        phpunitCodeQuality: true,
        doctrineCodeQuality: true,
        symfonyCodeQuality: true,
    )
;
