<?php

/**
 * @copyright Actra AG - https://www.actra.ch
 * @license   MIT
 */

declare(strict_types=1);

namespace actra\codingStandard\phpstan;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Named arguments follow the parameter order of the called function (see standards/php.md, section 4). PHP accepts any
 * order; readers and reviewers expect the declared one. Calls PHPStan cannot resolve, calls with spread arguments and
 * named arguments collected by a variadic parameter are skipped; positional arguments come first anyway.
 *
 * @implements Rule<Expr>
 */
final readonly class NamedArgumentOrderRule implements Rule
{
    public function __construct(
        private CalleeFinder $calleeFinder,
    ) {}

    #[Override]
    public function getNodeType(): string
    {
        return Expr::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $arguments = CallArguments::fromExpression(node: $node);
        if ($arguments === null || count(value: $arguments->names) < 2) {
            return [];
        }
        foreach ($arguments->boundArgs as $arg) {
            if ($arg->unpack) {
                return [];
            }
        }
        $callee = $this->calleeFinder->find(node: $arguments->call, scope: $scope);
        if ($callee === null) {
            return [];
        }

        $parametersAcceptor = ParametersAcceptorSelector::selectFromArgs(
            scope: $scope,
            args: $arguments->boundArgs,
            parametersAcceptors: $callee->getVariants(),
            namedArgumentsVariants: $callee->getNamedArgumentsVariants(),
        );
        $positions = [];
        foreach ($parametersAcceptor->getParameters() as $position => $parameter) {
            if (!$parameter->isVariadic()) {
                $positions[$parameter->getName()] = $position;
            }
        }
        // Position of each named argument in the given order; names without a declared parameter go to a variadic
        // parameter or are reported by PHPStan itself
        $given = $this->positionsInGivenOrder(names: $arguments->names, positions: $positions);
        $expected = $this->sorted(positions: $given);
        if ($given === $expected) {
            return [];
        }
        // The closure of a partial function application takes its parameters in the order of the named placeholders:
        // `format(width: ?, text: ?)` is a closure ($width, $text), so a different order of them is intended
        $placeholders = $this->positionsInGivenOrder(names: $arguments->namedPlaceholders, positions: $positions);
        if ($placeholders !== $this->sorted(positions: $placeholders)) {
            return [];
        }

        return [
            RuleErrorBuilder::message(message: sprintf(
                'Named arguments of %s are not in the order of its parameters: given %s, expected %s.',
                $this->calleeFinder->describe(callee: $callee),
                implode(separator: ', ', array: array_keys(array: $given)),
                implode(separator: ', ', array: array_keys(array: $expected)),
            ))
                ->identifier(identifier: 'actra.namedArgumentOrder')
                ->build(),
        ];
    }

    /**
     * @param list<string>       $names
     * @param array<string, int> $positions
     *
     * @return array<string, int>
     */
    private function positionsInGivenOrder(array $names, array $positions): array
    {
        $given = [];
        foreach ($names as $name) {
            if (array_key_exists(key: $name, array: $positions)) {
                $given[$name] = $positions[$name];
            }
        }

        return $given;
    }

    /**
     * @param array<string, int> $positions
     *
     * @return array<string, int>
     */
    private function sorted(array $positions): array
    {
        asort(array: $positions);

        return $positions;
    }
}
