# Decision Rules V1

## Scope

These rules define the exact behavior of `scripts/mccabe-scan.js` for v1. Keep reports reproducible by following this rule set instead of mixing conventions from multiple external tools.

## Counted as `+1`

- `if`
- each `else if`
- `for`
- `for...of`
- `for...in`
- `while`
- `do...while`
- each non-`default` `case`
- `catch`
- ternary `?`
- logical `&&`
- logical `||`

## Not Counted

- `else`
- `default`
- `switch` keyword itself
- `return`
- `break`
- `continue`
- `throw`
- `??`
- `?.`

## Canonical Boundary

Mark a function as `canonical` only when all of the following are true:

1. The header matches a supported v1 function pattern directly.
2. The body uses braces and the brace matcher closes the function cleanly.
3. The function range can be isolated without overlap ambiguity.

## Heuristic Boundary

Mark a function-like block as `heuristic` when:

1. Recovery depends on a weaker pattern.
2. Syntax ambiguity prevents canonical confidence but still exposes a likely function boundary.

Heuristic findings are visible in coverage and warnings only. They never enter aggregate math.

## Unsupported Boundary

Mark as `unsupported` when:

1. No reliable function boundary can be established.
2. The syntax is outside v1.
3. The file extension is outside the JS/TS family handled by the script.

Current v1 treats class/object methods as unsupported rather than heuristic.

## Supported File Extensions

- `.js`
- `.cjs`
- `.mjs`
- `.ts`
- `.cts`
- `.mts`

## Default Repo Exclusions

- `.git`
- `.codex`
- `.omx`
- `node_modules`
- `dist`
- `build`
- `coverage`

## Output Rules

### Canonical aggregates

Only `mode: canonical` functions contribute to:

- aggregate complexity sum
- `max`
- `mean`
- `median`
- bucket distribution
- hotspot density

### File hotspot density

`hotspot density = canonical functions with complexity > 10 / canonical function count`

If a file has zero canonical functions, its hotspot density is `0`.

### Ranking

- Function hotspots rank by higher complexity, then file path, then line number.
- Risky files rank by higher hotspot density, then higher max complexity, then higher aggregate complexity sum.

## Expected Examples

- Nested `if` example from the local report: `3`
- Expression-body arrow function: unsupported in v1
- A `switch` with two non-default cases adds `2`
