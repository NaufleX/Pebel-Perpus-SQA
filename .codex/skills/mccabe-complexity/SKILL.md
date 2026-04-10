---
name: mccabe-complexity
description: Analyze McCabe/cyclomatic complexity for JavaScript and TypeScript code using the McCabe method summarized from `Laporan - McCabe.docx`. Use when Codex needs to measure complexity for a single function or file, build a feature slice report from an explicit file set, or produce a repo/project hotspot summary while keeping McCabe canonical only at the function level and treating file/feature/repo outputs as derived aggregates. In the BookEZ repo at `C:\xampp\htdocs`, target `assets/js` for app code and run the bundled scanner from `.codex/skills/mccabe-complexity/...`.
---

# McCabe Complexity

## Overview

Use this skill to measure McCabe/cyclomatic complexity in JS/TS code without adding dependencies. The bundled script keeps the canonical McCabe unit at the function level and treats file, feature, and repo results as derived summaries built only from `canonical` function results.

In this BookEZ repo, the real application JS lives under `assets/js`. The skill folder itself lives under `.codex/skills/mccabe-complexity`, so repo-local commands must use that path, not `skills/mccabe-complexity`.

## Workflow

1. Decide the requested view.
   - Single file: analyze one source file and inspect per-function scores plus file summary.
   - Feature slice: resolve an explicit file set first, then run the feature view over those files.
   - Repo/project: scan a root directory and review hotspots plus coverage/skips.
2. Check support boundaries before trusting numbers.
   - Canonical v1 support: function declarations, assigned function expressions, and block-body arrow functions.
   - Unsupported v1: class/object methods, expression-body arrows, decorators, computed property methods, overload signatures without bodies, and syntax that breaks stable brace matching.
   - `heuristic` and `unsupported` findings must stay visible as warnings/coverage only. They never enter aggregate math.
3. Run the bundled scanner.
4. Interpret the result using the McCabe method summary and decision rules references.
5. If the request targets a non-JS/TS file such as PHP, do not pretend the bundled scanner supports it.
   - Say explicitly that scanner-native canonical scoring is unavailable for that syntax.
   - Use a manual or token-aware fallback only when the user still needs a one-off report.
   - Keep the fallback on the same disclosed decision-point rules and label the result as a language-specific adaptation, not scanner output.
6. If the request is broader than supported syntax, keep the report honest: surface the gaps, do not invent a canonical score.

For BookEZ:

- Prefer `assets/js` for repo or area summaries.
- Use explicit file paths such as `assets/js/booking.js` or `assets/js/booking-list.js` for single-file checks.
- A repo-root scan on `.` is now safer because `.codex` is excluded from recursive repo walks, so the skill's own script and fixtures no longer pollute BookEZ hotspot output.

## Commands

### Single file

```powershell
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope file --target assets/js/booking.js --format json
```

### Feature slice from explicit files

Resolve files first with repo tooling, then pass them explicitly:

```powershell
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope feature --name booking-admin --path assets/js/booking.js --path assets/js/booking-list.js --format json
```

### Repo/project summary

```powershell
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope repo --target assets/js --format json
```

### Repo root summary in BookEZ

Use this only when you intentionally want the whole repo's JS/TS surface. The scanner excludes `.codex`, so skill infrastructure does not appear in the result.

```powershell
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope repo --target . --format json
```

## Unsupported Language Fallback

When the user asks for McCabe on a target outside the scanner's supported JS/TS family, for example a PHP controller:

- keep the source of truth clear: the bundled scanner is still JS/TS-only
- reuse the references in `mccabe-method.md` and `decision-rules.md`
- count decision points with a language-appropriate parser or token stream when possible
- present the result as a manual/token-aware adaptation for that language
- do not merge those fallback numbers into scanner-style repo/file aggregates as if they were canonical output from `mccabe-scan.js`

## Result Semantics

### Canonical output

- `mode: canonical` means the function boundary matched a supported v1 pattern and its body could be analyzed cleanly.
- Only `canonical` functions contribute to:
  - aggregate complexity sum
  - max/mean/median
  - bucket distribution
  - hotspot density

### Non-canonical output

- `mode: heuristic` means the tool recovered a function-like block but confidence was not strong enough for canonical math.
- `mode: unsupported` means the requested syntax is outside v1 or the boundary could not be established cleanly.
- `heuristic` and `unsupported` items appear in warnings, skip lists, and coverage counts only.

### File, feature, and repo views

- File view: a per-function list plus a file summary.
- Feature view: a report over an explicit file selection. Treat this as a reporting slice, not a native McCabe unit.
- Repo view: a governance summary over analyzed files, skipped files, and hotspots.

## Buckets

Use the same bucket vocabulary throughout the report:

- `1`
- `2-10`
- `11-20`
- `21-50`
- `>50`

Interpret the bands using [mccabe-method.md](./references/mccabe-method.md). For repo/file slices, report distribution and hotspots instead of claiming a single official McCabe number.

## References

- Open [mccabe-method.md](./references/mccabe-method.md) for the summary of the local report and source links.
- Open [decision-rules.md](./references/decision-rules.md) when you need the exact v1 counting rules, canonical boundary, or hotspot ranking behavior.
- Use `rg --files assets/js` first when you need to resolve BookEZ file targets before running a feature slice.

## Fixture Commands

Use these before claiming the skill works:

```powershell
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope file --target .codex/skills/mccabe-complexity/scripts/fixtures/basic.js --format json
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope file --target .codex/skills/mccabe-complexity/scripts/fixtures/loops.ts --format json
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope file --target .codex/skills/mccabe-complexity/scripts/fixtures/unsupported.js --format json
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope repo --target .codex/skills/mccabe-complexity/scripts/fixtures/repo-sample --format json
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope file --target assets/js/booking.js --format json
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope repo --target assets/js --format json
node .codex/skills/mccabe-complexity/scripts/mccabe-scan.js --scope repo --target . --format json
```

## Sharing

To share the skill to another machine, archive the folder itself:

```powershell
Compress-Archive -Path .codex/skills/mccabe-complexity -DestinationPath dist/mccabe-complexity.zip -Force
```

The receiving machine can extract that folder into its Codex skills directory.
