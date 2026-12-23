<?php

/**
 * @copyright Actra AG - https://www.actra.ch
 * @license   MIT
 */

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Config\RuleCustomisationPolicyInterface;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

/** @var array<string, bool|array<string, mixed>> $rules */
$rules = require __DIR__ . '/config/php-cs-fixer.php';
/**
 * @var Closure(
 *     string $copyright,
 *     string $license,
 *     list<array{path: string, license: string, contains?: string}> $thirdParty
 * ): array{rule: array<string, mixed>, policy: RuleCustomisationPolicyInterface} $headerFactory
 */
$headerFactory = require __DIR__ . '/config/php-cs-fixer-header.php';
$header = $headerFactory(
    copyright: 'Actra AG - https://www.actra.ch',
    // MIT for public libraries, proprietary for closed projects
    license: 'MIT',
    // Folders with code adapted from third-party libraries keep its license (see standards/php.md, section 2), e.g.
    // ['path' => '/src/phone/', 'license' => 'Apache-2.0']
    thirdParty: [],
);

return new Config()
    ->setRiskyAllowed(true)
    // PHP-CS-Fixer 3.95 supports the syntax up to PHP 8.5 only: remove this once it supports PHP 8.6
    ->setUnsupportedPhpVersionAllowed(true)
    ->setParallelConfig(ParallelConfigFactory::detect())
    ->setRules([
        ...$rules,
        'header_comment' => $header['rule'],
    ])
    ->setRuleCustomisationPolicy($header['policy'])
    ->setFinder(
        Finder::create()
            ->in([
                __DIR__ . '/config',
                __DIR__ . '/src',
                __DIR__ . '/tests',
            ])
            // Syntax of PHP 8.6, a parse error on PHP 8.5: remove this once the package requires PHP 8.6
            ->notPath('Unit/phpstan/data/partial-application.php')
            ->append([__FILE__, __DIR__ . '/templates/.php-cs-fixer.dist.php']),
    );
