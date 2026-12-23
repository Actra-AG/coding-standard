# Upgrade

Changes of the Actra coding standard, newest first. ⚠️ marks changes that may make `composer check` of existing
projects fail or that change how projects work.

## v2.8.0 (2026-12-23)

- Target version PHP 8.6 for new projects and wherever the server and the dependencies support it
  ([php.md](standards/php.md)); projects on PHP 8.5 stay valid until their server is switched, and this package still
  installs on PHP 8.5. No action needed in projects that stay on PHP 8.5.
- New PHP 8.6 features to use: `clamp()` and partial function application (`strtolower(string: ?)`) for closures that
  only forward one call ([php.md](standards/php.md), section 3).
- To switch a project to PHP 8.6:
  1. Set `"php": ">=8.6"` in `composer.json`, `phpVersion: 80600` in `phpstan.neon`, and PHP 8.6 in
     `.ddev/config.yaml` and the CI workflow. Run `composer update`.
  2. Add `->setUnsupportedPhpVersionAllowed(true)` to `.php-cs-fixer.dist.php` (see
     [template](templates/.php-cs-fixer.dist.php)), otherwise PHP-CS-Fixer 3.95 refuses to run. Remove an own
     `'ternary_operator_spaces' => false`: the shared rule set switches the rule off on PHP 8.6.
  3. Add `#[Override]` to constants that override a constant of a parent class or interface; PHPStan reports them.
- ⚠️ `actra.namedArgumentOrder` and `actra.namedVariadicArgument` also check partial function applications: PHPStan may
  report new errors in projects that already use them. Put the arguments in the declared order, and pass the arguments
  of a variadic parameter of a built-in positionally (`array_map(?, $a, $b)`). Several named placeholders in a different
  order are not reported, because they define the parameter order of the closure ([php.md](standards/php.md),
  section 4).
- Requires PHPStan 2.4: older versions crash on partial function application. `composer update` installs it.
- Libraries run a full `composer update` before a release, because CI installs the newest tools
  ([versioning.md](standards/versioning.md), section 8).

## v2.7.0 (2026-12-10)

- New standard [refactoring.md](standards/refactoring.md), based on Martin Fowler's "Refactoring": no duplicated
  code, small behaviour-preserving steps, refactoring and features in separate commits, code smells and their usual
  refactoring. Binding for new and changed code; existing code is cleaned up when touched. No action needed in projects.

## v2.6.0 (2026-11-25)

- `vendor/bin/deploy` deploys to named targets: the new optional `deploy.json` keys `targets` (servers, e.g. stage and
  production, overriding the top-level keys) and `defaultTarget`, the option `--target <name>`, and
  `"confirm": "name"` for targets that are confirmed by typing their name ([tooling.md](standards/tooling.md),
  section 8, [template](templates/deploy.json)). Existing `deploy.json` files work unchanged. No action needed in
  projects.

## v2.5.2 (2026-11-21)

- `vendor/bin/deploy` suggests rolling back with `git revert` on the `defaultRef` branch, push and a normal deployment,
  instead of deploying the previous commit, which left the server checkout detached
  ([tooling.md](standards/tooling.md), section 8). No action needed in projects.

## v2.5.1 (2026-11-20)

- `vendor/bin/deploy` syncs live changes as a single commit on top of the `defaultRef` branch instead of a merge
  commit, so the history stays linear. On a conflict, pick the live changes with
  `git cherry-pick -x ..refs/deploy/live` instead of merging them ([tooling.md](standards/tooling.md), section 8).
  Merge commits created by v2.5.0 stay in the history. No action needed in projects.

## v2.5.0 (2026-11-20)

- `vendor/bin/deploy` syncs live changes: files that customers edit on the server (e.g. CMS content) and that are
  listed in the new optional `deploy.json` key `syncPaths` (`["content/"]`) are committed on the server, merged into
  the `defaultRef` branch and pushed to origin before deploying, instead of stopping the deployment
  ([tooling.md](standards/tooling.md), section 8). Requires Git 2.38 or newer locally. No action needed in projects
  without such edits.

## v2.4.1 (2026-11-08)

- A shared test helper in `tests/Double/` that provides an environment (database, network) skips with
  `TestCase::markTestSkipped()` when it is missing ([testing.md](standards/testing.md), section 3). No action needed
  in projects.

## v2.4.0 (2026-11-08)

- The Composer scripts print no progress output ([tooling.md](standards/tooling.md), section 2): add
  `--show-progress=none` to `cs` and `cs:fix`, `--no-progress` to `phpstan`, `phpstan:baseline` and `test`.
- New section "Token efficiency" in [AGENTS.md](AGENTS.md) for AI sessions. No action needed in projects.

## v2.3.0 (2026-11-08)

- New rules in [AGENTS.md](AGENTS.md) for AI assistants and public repositories: final reports list only what the diff
  does not show; public repositories are described neutrally; reviewing sessions verify reported changes with
  `git status` and `git diff`; sub-sessions never change the index or working tree; `composer check` also for
  documentation-only changes; no project knowledge only in local assistant memory. No action needed in projects.

## v2.2.0 (2026-11-08)

- ⚠️ Never name the variadic parameter of a PHP built-in: `array_map(callback: $f, array: $a, arrays: $b)` throws an
  `ArgumentCountError` at runtime, and PHPStan did not report it ([php.md](standards/php.md), section 4). The new rule
  `actra.namedVariadicArgument` reports it. Fix findings by passing all arguments positionally
  (`array_map($f, $a, $b)`) or by spreading a list (`array_push($list, ...$values)`); do not add them to the baseline.
  Project tests that search for such calls (e.g. for `arrays:`) can be removed.

## v2.1.0 (2026-11-06)

- `UPDATE` and `DELETE` filter only by the primary key or a unique key; set-based changes first select the IDs, then
  update or delete `WHERE id IN (…)` in the same transaction. No `UPDATE … JOIN …`. Such statements break MariaDB's
  safe update mode (on by default in `actra/yuf`) only with production data volumes (error 1175)
  ([performance.md](standards/performance.md), section 2). Existing statements are migrated when their code is
  changed; never switch safe update mode off.

## v2.0.1 (2026-11-02)

- `vendor/bin/deploy main` (the `defaultRef` branch named explicitly) checks out the branch with a fast-forward like
  `vendor/bin/deploy`; it left the server checkout detached. Other branches stay detached.

## v2.0.0 (2026-10-31)

- ⚠️ Raise the constraint to `"actra/coding-standard": "^2.0"` (`composer require --dev actra/coding-standard:^2.0`);
  `^1.x` does not install it. The major version marks the end of the build phase of the new Actra base: releases
  follow short development cycles again ([versioning.md](standards/versioning.md), section 1). The changes of v1 are
  in [docs/upgrade/v1.md](docs/upgrade/v1.md).
- ⚠️ Named arguments follow the parameter order of the called function ([php.md](standards/php.md), section 4).
  PHPStan reports a different order with the new rule `actra.namedArgumentOrder`, the first own rule of the standard
  (in `src/phpstan/`, autoloaded by Composer, enabled by `config/phpstan.neon`). Fix findings by reordering the named
  arguments as the message says; do not add them to the baseline.
- The [template](templates/.php-cs-fixer.dist.php) of `.php-cs-fixer.dist.php` declares the type of the header
  helper, so PHPStan can analyse the file. Projects that list it in their PHPStan `paths` copy the `@var` block and
  the `$headerFactory` lines.

## Older versions

- [v1](docs/upgrade/v1.md)
