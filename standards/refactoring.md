# Refactoring

Based on Martin Fowler, "Refactoring" (1st edition, Java; 2nd edition, JavaScript). Apply his recommendations wherever
they fit PHP and do not conflict with the priorities in [AGENTS.md](../AGENTS.md) (security, correctness, performance,
then brevity).

## 1. Goals

- Code is as short and clear as possible: every line earns its place. Shorter never wins over clearer.
- No duplicated code. Before writing logic, search for an existing method that already does it; extend or reuse it
  instead of copying. Duplication found in a file you touch is removed (Extract Method, Pull Up Method, Extract Class).
- Write code for humans first: a reader understands a method without reading its callers or its callees.

## 2. Working method

- Refactoring changes structure, never behaviour. Do it in small steps, each one keeping the tests green (see
  [testing.md](testing.md), section 2, for characterization tests before refactoring).
- Separate refactoring from feature work: first make the change easy (refactor), then make the easy change. Never mix
  both in one commit (`refactor:` and `feat:`/`fix:` commits, see [git.md](git.md)).
- Refactor when code is touched, not in separate big-bang rewrites ("leave every file cleaner", see
  [AGENTS.md](../AGENTS.md)). Larger refactorings follow a plan in `docs/plans/<topic>/`.
- Performance tuning comes after a clean structure and is based on measurement (see
  [performance.md](performance.md)), except for the default rules there (no queries in loops, caching).

## 3. Code smells and their usual refactoring

- Duplicated code: Extract Method, Pull Up Method, Extract Class, Form Template Method.
- Long method: Extract Method, Replace Temp with Query, Decompose Conditional.
- A comment explaining what a block does: Extract Method with an intention-revealing name.
- Large class: Extract Class (one purpose per class, see [php.md](php.md)).
- Long parameter list: Introduce Parameter Object, Preserve Whole Object.
- Divergent change / shotgun surgery: Extract Class, Move Method, Move Field.
- Feature envy: Move Method to the class whose data it uses.
- Data clumps, primitive obsession: Extract Class, Replace Data Value with Object, enums.
- Switch on a type code: Replace Conditional with Polymorphism, enum methods.
- Nested conditionals: Replace Nested Conditional with Guard Clauses (return early).
- Temporary field, speculative generality, dead code: Remove it (no code "for later", see [versioning.md](versioning.md), section 4).
- Message chains, middle man: Hide Delegate, Remove Middle Man.
- Flag argument (`bool $html`): Replace Parameter with Explicit Methods, or an enum.

## 4. Rules

- Methods are short and do one thing at one level of abstraction. A method that needs a comment to explain its parts
  is split into well-named methods; comments explain *why*, not *what*.
- Names reveal intention (Rename Method, Rename Variable); rename instead of commenting a bad name.
- Separate queries from modifiers (Separate Query from Modifier): a method either returns a value or changes state.
- Prefer guard clauses and early returns over nested `if`/`else`.
- Encapsulate: no public mutable state; collections are returned as copies or read-only views.
- Tests may repeat setup for readability, but share fixtures through data providers, factories or test doubles instead
  of copying code blocks.
