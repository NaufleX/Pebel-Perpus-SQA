---
name: bookez-ez
description: Handle end-to-end engineering tasks for the BookEZ (PBL-Perpustakaan) PHP MVC repository with deep cross-layer analysis and execution. Use when the user mentions $bookez-ez, starts a message with `EZ:`, or asks for BookEZ work such as bug fixing, feature implementation, refactoring, tracing flows across View-Controller-Model-JS-CSS, improving validation/security, updating docs, or reviewing impact across admin/member/booking modules.
---

# BookEZ EZ

Execute BookEZ tasks with strict architecture awareness and deeper impact analysis before editing code.
Use this skill as the default operating playbook for the repository when `EZ:` appears at the start of user messages.

## Execution Workflow

1. Parse request and normalize trigger.
- Treat `EZ:` as an explicit signal to activate this skill.
- Remove the prefix mentally and rewrite the task as a concrete engineering objective.
- Identify whether the task is feature, bug, refactor, review, or analysis.

2. Build minimum context from project docs first.
- Read root `AGENTS.md` and relevant folder-level `AGENTS.md` before code edits.
- Use `FLOW_FITUR.md` to map affected flow across View, Controller, Model, JS, and CSS.
- Load only the files directly tied to the requested task to keep context focused.

3. Perform deep impact analysis before changing files.
- Trace user path end-to-end from route to controller, model query, and rendered view.
- Check role-based behavior (`user`, `admin`, `super_admin`) and session guards.
- Check AJAX endpoint contracts (query params, JSON payload, response shape, and UI selectors).
- Note adjacent files likely affected even if not modified.

4. Implement changes with MVC and module boundaries intact.
- Keep controller logic as orchestration, model as data access, and view as rendering.
- Keep JS page-specific and avoid introducing global-side effects outside intended modules.
- Keep CSS scoped by feature/page; avoid leaking style changes into unrelated pages.
- Preserve existing naming conventions and URL/action patterns (`index.php?page=...&action=...`).

5. Validate after edits.
- Run `php -l` for changed PHP files.
- Run targeted checks for affected JS/CSS assets.
- Run `npm run build:css` only when Tailwind pipeline sources change (`assets/css/input.css`).
- Confirm no route/action mismatch and no obvious broken include path.

6. Close task with repository hygiene.
- Update the relevant `AGENTS.md` when responsibilities, files, or folder structure change.
- Update `FLOW_FITUR.md` when feature-flow mapping changes materially.
- Report what changed, what was validated, and what remains unverified.

## Task Modes

### Bug Fix Mode
- Reproduce using route/action and existing JS events.
- Locate fault source across controller validation, model query, and view bindings.
- Fix the root cause first; add guard rails for edge cases.
- Re-check related flows that share endpoint/model logic.

### Feature Mode
- Map feature to existing module ownership from `FLOW_FITUR.md`.
- Add or extend controller action, model method, view section, and asset hooks coherently.
- Keep compatibility with current role access and status workflow (booking/check-in/reporting).
- Prefer incremental extension over large rewrites.

### Refactor Mode
- Preserve behavior first; improve structure second.
- Refactor by layer to avoid mixed concerns.
- Confirm all existing selectors, endpoint names, and expected payload fields still match.
- Call out any risky assumptions explicitly.

### Review Mode
- Prioritize findings over summary.
- List issues by severity with concrete file and line references.
- Focus on bugs, regressions, validation gaps, and missing tests.
- Mention residual risk when no issues are found.

## BookEZ-Specific Guardrails

- Respect front-controller routing through `.htaccess` and `index.php`.
- Keep authentication and authorization checks consistent with role expectations.
- Preserve booking constraints: operation hours, holiday rules, capacity, schedule conflicts, and check-in timing.
- Preserve client-side compatibility with existing IDs/classes/data-attributes used in JS modules.
- Avoid committing secrets; keep local credential changes in non-tracked config files.

## Use References

- Read [project-map.md](references/project-map.md) for fast architectural targeting.
- Read [deep-analysis-checklist.md](references/deep-analysis-checklist.md) before substantial modifications or reviews.

## Response Standard

- Start with the implemented outcome.
- List changed files and rationale.
- State validation commands run and their result.
- State any blockers, assumptions, or follow-up checks.
