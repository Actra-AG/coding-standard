<?php

/**
 * @copyright Actra AG - https://www.actra.ch
 * @license   MIT
 */

declare(strict_types=1);

// Fixture of NamedArgumentOrderRuleTest and NamedVariadicArgumentRuleTest, with deliberate errors (excluded in
// phpstan.neon) and PHP 8.6 syntax (excluded in .php-cs-fixer.dist.php)

namespace actra\codingStandard\tests\Unit\phpstan\data;

/**
 * @param list<int> $values
 */
function partialExamples(Mailer $mailer, array $values): void
{
    // Correct order, first-class callables, positional placeholders
    str_pad(string: ?, length: 3);
    $mailer->send(to: 'a', subject: ?, body: 'c');
    Mailer::create(host: ?, tls: true);
    format(...);
    format(?, width: 10);
    array_map(callback: ?, array: $values);
    array_map(?, $values, $values);
    'a' |> str_pad(string: ?, length: 3);

    // The order of the placeholders is the parameter order of the closure
    format(width: ?, text: ?);

    // Wrong order
    str_pad(length: 3, string: ?);
    $mailer->send(subject: ?, to: 'a');
    Mailer::create(tls: true, host: ?);
    format(width: 10, text: 'a', break: ?);
    'a' |> str_pad(length: 3, string: ?);

    // Named argument for the variadic parameter of a built-in
    array_map(callback: ?, array: $values, arrays: $values);
    sprintf(format: '%d', values: ?);
}
