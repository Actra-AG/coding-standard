<?php

/**
 * @copyright Actra AG - https://www.actra.ch
 * @license   MIT
 */

declare(strict_types=1);

namespace actra\codingStandard\phpstan;

use PhpParser\Node\Arg;
use PhpParser\Node\ArgPlaceholder;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\CallLike;
use PHPStan\Node\FunctionCallableNode;
use PHPStan\Node\MethodCallableNode;
use PHPStan\Node\StaticMethodCallableNode;

/**
 * Arguments of a call or of a partial function application (`trim(string: ?)`, PHP 8.6), for the own rules about
 * arguments. PHPStan passes partial function applications to rules as *CallableNode instead of the call.
 */
final readonly class CallArguments
{
    /**
     * @param list<Arg>    $boundArgs         Arguments with a value
     * @param list<string> $names             Names of all named arguments, also of placeholders, in the given order
     * @param list<string> $namedPlaceholders Names of the named `?` placeholders, in the given order
     */
    private function __construct(
        public CallLike $call,
        public array $boundArgs,
        public array $names,
        public array $namedPlaceholders,
    ) {}

    /**
     * Returns null if the expression is not a call
     */
    public static function fromExpression(Expr $node): ?CallArguments
    {
        $call = match (true) {
            $node instanceof CallLike => $node,
            // @phpstan-ignore phpstanApi.instanceofAssumption (only way to get the call, covered by tests)
            $node instanceof FunctionCallableNode,
            // @phpstan-ignore phpstanApi.instanceofAssumption (only way to get the call, covered by tests)
            $node instanceof MethodCallableNode,
            // @phpstan-ignore phpstanApi.instanceofAssumption (only way to get the call, covered by tests)
            $node instanceof StaticMethodCallableNode => $node->getOriginalNode(),
            default => null,
        };
        if ($call === null) {
            return null;
        }
        $boundArgs = [];
        $names = [];
        $namedPlaceholders = [];
        foreach ($call->getRawArgs() as $arg) {
            if ($arg instanceof Arg) {
                $boundArgs[] = $arg;
                if ($arg->name !== null) {
                    $names[] = $arg->name->toString();
                }
            } elseif ($arg instanceof ArgPlaceholder && $arg->name !== null) {
                $names[] = $arg->name->toString();
                $namedPlaceholders[] = $arg->name->toString();
            }
        }

        return new CallArguments(
            call: $call,
            boundArgs: $boundArgs,
            names: $names,
            namedPlaceholders: $namedPlaceholders,
        );
    }
}
