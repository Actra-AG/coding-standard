# Versioning and Public API

## 1. Release cycle

- Prefer short development cycles: small changes, released soon after they are done, instead of collecting many
  changes for a big release. Small releases are easier to review, upgrade and roll back.
- A version is released with a commit: the commit that completes the change also adds its `UPGRADE.md` section with
  version and date (see section 6) and is tagged with that version.
- Packages hosted on GitHub (libraries, public modules) publish a GitHub release for every version tag, with the
  `UPGRADE.md` section of that version as release notes, so consumers see them on GitHub and can be notified. The
  workflow [release.yml](../templates/.github/workflows/release.yml) creates the release when the tag is pushed; do
  not create releases by hand. Projects that keep a `CHANGELOG.md` instead (a documented deviation) are supported by
  the same workflow. Applications without consumers need no GitHub releases.
- A library with a skeleton or template project (the starting point of `composer create-project`) checks on every
  release whether the skeleton needs an update: the constraint for a new major version, code affected by a ⚠️ entry
  of `UPGRADE.md`, setup or settings changed in the docs. Report the result; if it needs an update, give the prompt
  for a separate session in the skeleton project. The project's `AGENTS.md` names the skeleton.

## 2. Versions

Packages are versioned with Git tags in the format `vMAJOR.MINOR.PATCH`, based on
[Semantic Versioning](https://semver.org), with one deliberate difference: breaking changes do not force a new major
version.

- **major:** a major step of the package that brings many new features. Decided deliberately, never just because of
  a breaking change.
- **minor:** new features and/or breaking changes (may include fixes).
- **patch:** bug fixes only, no breaking changes.

Check the existing tags (`git tag --sort=-v:refname`) before suggesting the next version.

Because minor versions may contain breaking changes, a Composer constraint like `^4.7` also installs breaking changes.
Consumers read `UPGRADE.md` before running `composer update`, and `composer check` must be green afterwards. A library
that depends on such a package locks its minor version (see section 8), because its own consumers cannot adapt the
library's code.

## 3. Public API

In a library, everything a consumer can use is API:

- every public class, interface, method, constant and enum case,
- every argument **name** (consumers use named arguments) and argument order,
- return types and thrown exceptions,
- generated output (HTML markup, CSS classes, attributes, texts consumers compare against),
- documented behaviour.

Internal classes that are not meant for consumers are marked with `@internal`.

## 4. Breaking changes

A breaking change forces consumers to adapt their code or styling: renamed or removed class, method, argument or enum
case, changed signature or return type, documented behaviour that no longer works as before, changed HTML output.

- **No backwards compatibility layers:** change or remove the API directly. No `@deprecated`, no aliases, no old and
  new API side by side, no properties or arguments kept only so old calls keep working, no adapters or shims. They
  are noise and block new designs; consumers migrate with `UPGRADE.md`. Existing layers are removed when their area is
  changed next.
- Not compatibility layers: guards that make a misuse fail loudly (an override that throws for an untyped parent
  method), verification of old stored data (legacy password hashes rehashed on login), stable values that callers
  persist or compare (enum values, database values).
- **Exception, generated HTML of libraries:** a library update keeps the look of existing output, because templates
  and CSS of projects are changed manually by the frontend developer (see
  [html-javascript.md](html-javascript.md)).
  - Allowed without the frontend developer: changes that do not affect the layout (form actions, corrected attribute
    values such as `for`, `id`, `aria-*`). Hidden inputs only where no sibling selector sees them (e.g.
    `.form>:not([type=hidden])+*`): before the visible content or as last child of the form.
  - Not allowed: other elements, nesting, classes or visible texts in existing output.
  - New markup only as opt-in (new renderer, new argument). A change of existing markup needs the frontend developer
    first and an `UPGRADE.md` entry marked with ⚠️, with the HTML before and after.
- **No feature may be lost:** the replacement ships in the same release, or `UPGRADE.md` says how projects do it
  themselves.
- Every breaking change is listed in `UPGRADE.md`, marked with ⚠️, with a short before/after example.
- Breaking changes are released as minor version (or as part of a major version, see section 2).

## 5. Bug fixes

A bug fix that corrects clearly unintended behaviour (wrong results, exceptions, invalid SQL/HTML, security issues) is
not a breaking change, even if results change, as long as consumers need no code change. List noticeable fixes in
`UPGRADE.md` without ⚠️ and release them as patch (or as minor together with new features).

## 6. UPGRADE.md

- Libraries keep an `UPGRADE.md` with one section per version, newest first. Each section has the version and the
  release date (`YYYY-MM-DD`). There is no "unreleased" section: the section is added by the commit that releases the
  version.
- Projects without an `UPGRADE.md` decide with every change whether adding one would be useful, e.g. when the project
  gets consumers or when a change needs migration instructions.
- Keep entries as short as possible: what changes and what consumers must do, as one sentence or a short bullet list.
  A before/after example only for breaking changes, with the smallest code that shows the change. A reason only in a
  few words where it helps to adapt. No implementation details, no repetition of the commit message; these belong in
  the commit, the code or `docs/`. Changes without visible effect for consumers (refactorings, tests, internal fixes)
  are not listed.
- Never leave out what a consumer must do: every breaking change, migration step and required rebuild stays listed.
- If `UPGRADE.md` gets long, move the sections of older versions (e.g. per major version) to
  `docs/upgrade/v<major>.md` and link them at the end.

````markdown
## v4.8.0 (2026-10-07)

### ⚠️ `FormField::create()` requires a `label`

Before: `FormField::create(name: 'email')`. After: `FormField::create(name: 'email', label: 'Email address')`.

### Other changes

- `AmountParser::toInt()` returns `null` on overflow instead of `PHP_INT_MAX`.
- New `DateField` for dates without time.
````

## 7. Database and assets of libraries

- A library that owns database tables ships `db/schema.sql` (and `db/data.sql` for required rows) for new
  installations and one `db/updates/<version>.sql` per release that changes them. The `UPGRADE.md` section of that
  version names the update script. Schema changes are breaking changes for projects that query the tables directly.
- A library that ships CSS or JavaScript says in the `UPGRADE.md` section of every release that changes them whether
  projects must rebuild their bundles or republish the files.

## 8. Raising a dependency

- **Before every release** (applications without releases: before every deployment), update
  `actra/coding-standard` and every Actra library the project uses (`actra/yuf`, `actra/backend`, …) to their latest
  released version (`composer update`, `composer outdated "actra/*"` lists what is behind). Read their `UPGRADE.md`
  entries since the installed version and apply them, also the non-breaking ones (e.g. new rules for code touched in
  the release). Release only with a green `composer check`. So rules, PHPStan configuration and fixes arrive early,
  and breaking changes never pile up into one large migration.
  - Libraries do not commit `composer.lock`, so CI installs the newest tools: a local `composer check` with older ones
    (e.g. PHPStan) can be green while CI fails. Run a full `composer update` before the release.
  - Libraries that lock the minor version (`~6.2.0`) raise the constraint to the latest minor version. The lower bound
    still follows the rule below; "latest" means the installed version and the locked minor version.
  - If an update needs a larger migration, release the pending changes first and do the migration in its own release,
    instead of releasing without the update.
- Read the `UPGRADE.md` of the dependency from the installed to the new version and adapt the code to every change
  marked ⚠️ before raising the constraint.
- The lower bound of the constraint is the lowest version that has every API the code uses (`4.15`, not the newest
  release). Check `composer check` against exactly that version
  (`composer update vendor/package --with vendor/package:4.15.0`).
- Applications use `^4.15`. Libraries lock the minor version of a dependency that may break in minor versions
  (`~4.15.0` = patches only), because a newer minor version can break the library in its consumers' projects; the
  library raises it deliberately with its own release.
- Raise a dependency with many releases in steps: one released version of the dependency per step, each with a green
  `composer check`, instead of one jump over all breaking changes.

## 9. Defaults

- New behaviour that improves security or performance is on by default. Where it breaks something, projects opt out
  with a documented switch, named in the docs and in `UPGRADE.md`.
- A feature that needs data of the project (a directory, credentials, a cache) gets a required argument, not an
  optional one: `?FileCache $tokenCache` without default, so no project silently runs without it. `null` is the
  explicit opt-out.
- Changing an existing default is a breaking change (⚠️ in `UPGRADE.md`, with what to do, see section 4).
