# AGENTS.md

Global instructions for developers and AI assistants working in any Actra project. Projects install this repository as
development dependency `actra/coding-standard`; their own `AGENTS.md` refers to this file and adds project-specific
instructions. Links in this file are relative to this file (`vendor/actra/coding-standard/` in projects).

## Standards

- Follow the coding standard in [standards/](standards). It is binding for all new and changed code:
  - [formatting.md](standards/formatting.md), [naming.md](standards/naming.md), [php.md](standards/php.md)
  - [performance.md](standards/performance.md), [security.md](standards/security.md),
    [html-javascript.md](standards/html-javascript.md), [i18n.md](standards/i18n.md)
  - [refactoring.md](standards/refactoring.md), [testing.md](standards/testing.md), [tooling.md](standards/tooling.md)
  - [versioning.md](standards/versioning.md), [git.md](standards/git.md)
  - Craft CMS projects: [craft.md](standards/craft.md)
- Key rules: PER Coding Style, `declare(strict_types=1);` and the copyright header in every PHP file, `final` by
  default, fully typed, no `mixed` in own code, enums for every fixed set of values, named arguments, one purpose per
  class, pure logic separated from I/O, validate input at the boundary, escape output by default, bound SQL parameters
  only, no backwards compatibility layers (change APIs directly, consumers migrate with `UPGRADE.md`, see
  [versioning.md](standards/versioning.md), section 4).
- Priorities, in this order: 1. security, 2. correctness, 3. performance, 4. everything else (readability,
  brevity, convenience). A higher priority is never traded for a lower one. Respond and return early wherever it keeps
  the response secure and correct, no queries in loops, cache wherever it saves noticeable time (see
  [performance.md](standards/performance.md)).
- Security and performance improvements are on by default; features that need project data get a required argument
  (`null` as explicit opt-out). Changing a default is breaking (see [versioning.md](standards/versioning.md),
  section 9).
- Explicit comparisons only: always `=== null` / `!== null` (never `is_null()`), never `isset()`, never `empty()`, never
  `==` (see [php.md](standards/php.md), section 5).
- Imperative rules ("do", "never", "always") are mandatory. "Prefer" and "should" mark defaults: deviate only with a
  reason that you can name in the code review.
- Projects may add stricter or project-specific rules in their own `AGENTS.md`, but do not weaken or repeat these
  rules. A project that must deviate says so explicitly in its own `AGENTS.md`, with the reason.
- Leave every file you touch cleaner than you found it, but keep each change focused on one topic. Do not reformat
  unrelated code.
- Run `composer check` (code style, PHPStan, tests) before finishing a task (see [tooling.md](standards/tooling.md));
  it must be green. A PHPStan baseline may only shrink. Fix code style with `composer cs:fix`. This also applies
  before proposing a commit for documentation- or template-only changes.
- Without a local PHP of the required version, run PHP and Composer commands through DDEV (`ddev composer check`), if
  the project has a `.ddev/` configuration. If DDEV is not running, ask the user to start it (`ddev start`).
- Do not add Composer or npm packages without asking. Before adopting third-party code, check that its license is
  compatible with the project's license (see [php.md](standards/php.md), section 2); ask when in doubt.

## Working on a task

- Prefer short development cycles: small, focused changes that can be released soon.
- Before changing behaviour, write down (or test) what the existing code does, so no feature gets lost.
- Larger refactorings are done one area at a time. Plans, designs and handover notes live in `docs/plans/<topic>/`
  (`docs/plans/forms/plan.md`), apart from the user docs in `docs/`; follow the plan and append handover notes there.
  A finished plan gets a last handover note and moves to `docs/plans/done/<topic>/` as history; it is not deleted.
- Frontend review: in projects with a frontend developer or designer (the project's `AGENTS.md` says so, without
  naming them), every change of HTML templates or CSS needs their approval before it is released. The handover notes
  of the task (without a plan: the final report) list the changed templates and CSS files under "Frontend review",
  each with a short note what changed; the QA of a plan collects them into one list.
- AI assistants may change HTML templates as long as the design does not change (see
  [html-javascript.md](standards/html-javascript.md)): texts, attributes that no CSS selector matches, content markup
  that reuses existing elements and classes the way the project already uses them, and template conditions that only
  show or hide an existing element by permission. In Craft projects, they may also move logic out of Twig templates
  into PHP (see [craft.md](standards/craft.md), section 2). They never add new or changed `class` values beyond
  existing patterns or `style` attributes, never change layout or structure in a way that affects the design, never
  edit CSS, and edit JavaScript only when the user decides so (ask). Write each such change as a task for the frontend
  developer (what, where, why) and list it under "Frontend review" in the handover notes or the final report. Every
  template change of an AI assistant is listed there too, with a short note, so it is reviewed before release.
- Fix problems at their cause: when it lies in a library maintained by Actra (e.g. `actra/yuf`, `actra/backend`:
  bug, missing typed API or feature), add no local workaround (wrapper, cast, copy of library code) in the consuming
  project. Describe the cause and write a complete prompt for the library's own session (goal, the cleanest API
  proposal, tests, `README.md` and a complete `UPGRADE.md` entry). After the library release, the project raises its
  constraint and migrates (see [versioning.md](standards/versioning.md), section 8). Changed HTML output of a library
  in a project is such a cause: the library restores the old output (see [versioning.md](standards/versioning.md),
  section 4); the project adapts no templates, CSS or JavaScript to it.
- Sessions working in parallel never write the same files (`UPGRADE.md`, a plan): they return the text and the
  reviewing session merges it. The reviewing session checks every reported change with `git status` and `git diff`
  instead of trusting the report (sessions sometimes report edits to `UPGRADE.md` or plans that they did not make).
- Sub-sessions never run git commands that change the index or the working tree (`git add`, `git rm`, `git mv`,
  `git reset`, `git restore`, `git stash`, `git checkout`, `git switch`); read-only git commands are fine.
- Never keep project knowledge, decisions or open tasks only in the local memory of an AI assistant: it is lost with
  the machine. Rules and decisions go into git (`AGENTS.md`, `standards/`, `docs/plans/`), open tasks into
  the team's task tracker.
- Mention assumptions. Ask when a requirement is ambiguous and the answer changes the result.
- Before adding a rule to the `AGENTS.md` or the standards of a project, decide whether it applies to every Actra
  project. If so, add it to this coding standard instead (with a release), and keep only the project-specific part in
  the project.

## Response style

- Be concise. No filler text, no introductory or concluding pleasantries.
- Do not summarize or restate the problem unless asked.
- Mention assumptions when relevant.
- Do not mention the attached context unless it is needed for the answer.
- When code is requested, show only the changed code blocks, each with its file path. Do not repeat unchanged
  surrounding code.
- Final reports list only what the diff does not show: decisions, deviations, what was not verified or not done,
  surprises, open questions, the commit message and the release tag. No file-by-file lists of changes; the user reads
  the diffs in the IDE.
- Explain code with short inline comments in the code rather than long markdown paragraphs.

## Token efficiency

Most tokens of an AI session are input: the conversation history, read files and command output, sent again with
every turn. Save them wherever security and correctness do not suffer; never skip a check or a file the task needs.

- Read only what the task needs: search first, then read the relevant part of large files. Do not read again what is
  already in the session, e.g. a file you just wrote.
- Delegate broad searches across many files to a sub-agent that returns only the result.
- Keep command output short: the Composer scripts print no progress (see [tooling.md](standards/tooling.md),
  section 2). Run only the affected tests while iterating, the complete `composer check` at the end. Never filter
  output in a way that can hide errors.
- One task per session. Suggest a new session for an unrelated task, and for a long task one session per step with
  handover notes in `docs/plans/<topic>/`.
- Developers choose model and effort per task: lower for routine changes, higher for design, security and reviews.
- Keep always-loaded context small: `AGENTS.md` files link details instead of repeating them, and a project enables
  only the MCP servers and plugins it needs.
- No token-saving tools that send prompts, code or command output to third-party services (to compress or route
  them): they may contain customer data. Prompts for a telegraphic answer style are not needed either: the response
  style above already keeps answers short, and reports must stay complete.

## Files

- Every file ends with a single newline (see [formatting.md](standards/formatting.md)).
- Keep `README.md` short: what the project is, how to install, configure and use it, links to details. Details go into
  topic files in `docs/` (`docs/forms.md`) or the code; remove what is outdated instead of adding to it. Keep the top
  level clean: no further documentation files there. Keep `UPGRADE.md` entries short (see
  [versioning.md](standards/versioning.md), section 6). Never leave out instructions developers or AI assistants
  need.
- Projects whose `.gitignore` whitelists tracked files: new top-level files or directories must be added there,
  otherwise they are not committed.
- Never commit secrets, credentials, personal data or real customer data (see [security.md](standards/security.md)).
- Public repositories (libraries, skeleton projects) are described neutrally: no customer, project or domain names, no
  real admin or login paths or directory layouts of live sites, no mail addresses, no hints at security weaknesses of
  old versions or at which sites still run them. Docs that mention older versions or migrations use generic examples
  only.

## Git & commits

- Never run `git commit`, `git add` or `git push` on your own. Prepare the commit message and let the user commit.
- Never deploy (`vendor/bin/deploy`) on your own; the user deploys (see [tooling.md](standards/tooling.md),
  section 8).
- Case-only file renames on macOS (`Foo.php` to `foo.php`) need `git mv` by the user.
- Inspect the actual changes (`git status`, `git diff`, `git diff --staged`) before proposing a commit message.
- Commit messages follow [git.md](standards/git.md) (Conventional Commits, short and clean).

## Before commit suggestions

When asked to review changes before commit, inspect the changed files and answer:

1. Read `README.md` and say whether it needs to be updated. Propose short additions only.
2. Read `UPGRADE.md` and say whether it needs to be updated (always for breaking changes), with a short entry. If the
   project has none, say whether adding one would be useful.
3. Suggest a commit message following [git.md](standards/git.md) and the style of previous commit messages.
4. For versioned packages, check the existing Git tags (`git tag --sort=-v:refname`) and suggest the next release tag
   (see [versioning.md](standards/versioning.md)). Check that the Actra dependencies are up to date
   (`composer outdated "actra/*"`, see [versioning.md](standards/versioning.md), section 8). For a library with a
   skeleton project, say whether the skeleton needs an update (see [versioning.md](standards/versioning.md),
   section 1).
