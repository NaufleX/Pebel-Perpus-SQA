# McCabe Method Summary

## Purpose

This reference condenses the local material `Laporan - McCabe.docx` and the linked primary references into a small set of rules another Codex instance can use without reopening the original `.docx`.

## Core Idea

McCabe/cyclomatic complexity measures the structural complexity of a program's control flow. The original McCabe paper frames the metric in terms of the control flow graph rather than physical code length.

## Canonical Formula

- Graph form: `V(G) = E - N + 2P`
  - `E` = edge count
  - `N` = node count
  - `P` = connected components
- Structured-program shortcut: `decision points + 1`

The local report uses the structured shortcut for practical explanation, including the nested `if` example whose value is `3`.

## Testing Meaning

The NIST structured testing reference ties cyclomatic complexity to the minimum number of linearly independent paths that need coverage. In practical terms: higher McCabe means more independent paths and a larger minimum testing burden.

## Common Interpretation Bands

Use these as practical bands, not as a universal law:

- `1`: straight-line flow
- `2-10`: relatively simple
- `11-20`: growing complexity, review and testing pressure rises
- `21-50`: high complexity
- `>50`: very high complexity

The local report also notes that thresholds are contextual. NASA guidance is stricter in safety-critical settings, while Microsoft/GNU tooling shows that rule implementations can vary.

## Important Limits

- McCabe is strongest at the function/module level.
- McCabe is not a complete quality metric.
- Different tools may count `switch`, compound conditions, or modern syntax differently.

## Inference Used by This Skill

The local report and references define McCabe at the function/module level. This skill therefore treats:

- function as the canonical unit in v1
- file/feature/repo as derived summaries over canonical function results

That file/feature/repo roll-up model is an implementation inference for this skill, not a claim that McCabe has a native project-level single-number definition.

## Source Links

- McCabe, 1976: https://www.cs.du.edu/~snarayan/sada/teaching/COMP3705/lecture/p1/mccabe.pdf
- NIST SP 500-235: https://nvlpubs.nist.gov/nistpubs/Legacy/SP/nistspecialpublication500-235.pdf
- SEI reference guide: https://www.sei.cmu.edu/documents/1625/1997_002_001_16523.pdf
- NASA assessment: https://ntrs.nasa.gov/api/citations/20205011566/downloads/20205011566.pdf
- NASA handbook note: https://swehb.nasa.gov/display/SWEHBVD/SWE-220%2B-%2BCyclomatic%2BComplexity%2Bfor%2BSafety-Critical%2BSoftware
- Microsoft CA1502: https://learn.microsoft.com/en-us/dotnet/fundamentals/code-analysis/quality-rules/ca1502
- GNU Complexity manual: https://www.gnu.org/software/complexity/manual/complexity.html
- IfSQ summary: https://www.ifsq.org/work-mccabe-1976.html
