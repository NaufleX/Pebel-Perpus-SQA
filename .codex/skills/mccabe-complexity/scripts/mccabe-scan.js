#!/usr/bin/env node

const fs = require("fs");
const path = require("path");

const SUPPORTED_EXTENSIONS = new Set([".js", ".cjs", ".mjs", ".ts", ".cts", ".mts"]);
const IGNORED_DIRECTORIES = new Set([".git", ".codex", ".omx", "node_modules", "dist", "build", "coverage"]);
const CONTROL_KEYWORDS = new Set([
  "if",
  "for",
  "while",
  "switch",
  "catch",
  "function",
  "return",
  "throw",
  "else",
  "do",
  "try",
]);

function main() {
  try {
    const options = parseArgs(process.argv.slice(2));
    const result = run(options);
    if (options.format === "json") {
      console.log(JSON.stringify(result, null, 2));
    } else {
      printText(result);
    }
  } catch (error) {
    console.error(error.message);
    process.exitCode = 1;
  }
}

function parseArgs(argv) {
  const options = {
    format: "text",
    top: 10,
    paths: [],
  };

  for (let index = 0; index < argv.length; index += 1) {
    const arg = argv[index];
    switch (arg) {
      case "--scope":
        options.scope = argv[++index];
        break;
      case "--target":
        options.target = argv[++index];
        break;
      case "--name":
        options.name = argv[++index];
        break;
      case "--format":
        options.format = argv[++index];
        break;
      case "--top":
        options.top = Number(argv[++index]);
        break;
      case "--path":
        options.paths.push(argv[++index]);
        break;
      case "--paths":
        while (argv[index + 1] && !argv[index + 1].startsWith("--")) {
          options.paths.push(argv[++index]);
        }
        break;
      default:
        throw new Error(`Unknown argument: ${arg}`);
    }
  }

  if (!options.scope) {
    throw new Error("Missing required argument: --scope");
  }

  if (!["file", "feature", "repo"].includes(options.scope)) {
    throw new Error("Invalid --scope. Use file, feature, or repo.");
  }

  if (options.scope === "file" && !options.target) {
    throw new Error("File scope requires --target <file>.");
  }

  if (options.scope === "repo" && !options.target) {
    throw new Error("Repo scope requires --target <directory>.");
  }

  if (options.scope === "feature" && options.paths.length === 0) {
    throw new Error("Feature scope requires at least one --path or --paths entry.");
  }

  if (!["json", "text"].includes(options.format)) {
    throw new Error("Invalid --format. Use json or text.");
  }

  if (!Number.isFinite(options.top) || options.top <= 0) {
    throw new Error("Invalid --top. Use a positive number.");
  }

  return options;
}

function run(options) {
  if (options.scope === "file") {
    const fileResult = analyzeFile(resolveInput(options.target));
    return {
      scope: "file",
      target: normalizeOutputPath(fileResult.path),
      rulesVersion: "mccabe-js-ts-v1",
      file: fileResult,
    };
  }

  if (options.scope === "feature") {
    const paths = dedupe(options.paths.map(resolveInput));
    const fileResults = paths.map(analyzeFile);
    return buildSliceResult("feature", options.name || "feature-slice", fileResults, options.top);
  }

  const root = resolveInput(options.target);
  const fileResults = collectRepoFiles(root).map(analyzeFile);
  return buildSliceResult("repo", normalizeOutputPath(root), fileResults, options.top);
}

function resolveInput(inputPath) {
  return path.resolve(process.cwd(), inputPath);
}

function normalizeOutputPath(inputPath) {
  return path.relative(process.cwd(), inputPath) || ".";
}

function analyzeFile(filePath) {
  const extension = path.extname(filePath).toLowerCase();
  const baseResult = {
    path: filePath,
    relativePath: normalizeOutputPath(filePath),
    extension,
    functions: [],
    skippedFunctions: [],
    warnings: [],
  };

  if (!fs.existsSync(filePath)) {
    baseResult.status = "missing";
    baseResult.warnings.push("File does not exist.");
    baseResult.summary = summarizeFunctions([], []);
    return baseResult;
  }

  if (!SUPPORTED_EXTENSIONS.has(extension)) {
    baseResult.status = "unsupported";
    baseResult.warnings.push(`Unsupported extension: ${extension || "(none)"}`);
    baseResult.summary = summarizeFunctions([], []);
    return baseResult;
  }

  const source = fs.readFileSync(filePath, "utf8");
  const masked = maskSource(source);
  const lineStarts = buildLineStarts(source);
  const functions = detectFunctions(masked, source, lineStarts);
  const skippedFunctions = detectUnsupportedFunctions(masked, lineStarts, functions);
  const summary = summarizeFunctions(functions, skippedFunctions);

  baseResult.status = "analyzed";
  baseResult.functions = functions.map((item) => ({
    name: item.name,
    line: item.line,
    complexity: item.complexity,
    bucket: item.bucket,
    mode: item.mode,
    kind: item.kind,
  }));
  baseResult.skippedFunctions = skippedFunctions;
  baseResult.summary = summary;

  if (functions.length === 0 && skippedFunctions.length === 0) {
    baseResult.warnings.push("No supported function bodies were detected.");
  }

  if (skippedFunctions.length > 0) {
    baseResult.warnings.push(`${skippedFunctions.length} function-like construct(s) were skipped.`);
  }

  return baseResult;
}

function detectFunctions(masked, source, lineStarts) {
  const candidates = [];
  const seen = new Set();

  collectByPattern(
    masked,
    /\b(?:async\s+)?function\s*\*?\s*([A-Za-z_$][\w$]*)?\s*\([^{};]*\)\s*(?::\s*[^={}{;]+)?\s*\{/g,
    "function",
    "canonical",
    (match, index, fullSource) => {
      const explicitName = match[1];
      if (explicitName) {
        return explicitName;
      }

      const before = fullSource.slice(Math.max(0, index - 80), index);
      const assignment = before.match(/([A-Za-z_$][\w$]*)\s*=\s*$/);
      return assignment ? assignment[1] : null;
    },
    candidates,
    seen,
    source,
    lineStarts,
  );

  collectByPattern(
    masked,
    /\b(?:const|let|var)\s+([A-Za-z_$][\w$]*)\s*=\s*(?:async\s*)?(?:\([^{};]*\)|[A-Za-z_$][\w$]*)\s*(?::\s*[^={}{;]+)?=>\s*\{/g,
    "arrow",
    "canonical",
    (match) => match[1],
    candidates,
    seen,
    source,
    lineStarts,
  );

  candidates.sort((left, right) => left.headerStart - right.headerStart);

  for (const candidate of candidates) {
    candidate.children = [];
  }

  for (let index = 0; index < candidates.length; index += 1) {
    const current = candidates[index];
    for (let innerIndex = index + 1; innerIndex < candidates.length; innerIndex += 1) {
      const inner = candidates[innerIndex];
      if (inner.headerStart > current.bodyEnd) {
        break;
      }
      if (inner.headerStart > current.bodyStart && inner.bodyEnd < current.bodyEnd) {
        current.children.push(inner);
      }
    }
  }

  for (const candidate of candidates) {
    const complexity = computeComplexity(masked, candidate);
    candidate.complexity = complexity;
    candidate.bucket = classifyBucket(complexity);
  }

  return candidates;
}

function collectByPattern(masked, pattern, kind, mode, getName, candidates, seen, source, lineStarts) {
  let match;
  while ((match = pattern.exec(masked)) !== null) {
    const fullMatch = match[0];
    const braceOffset = fullMatch.lastIndexOf("{");
    const bodyStart = match.index + braceOffset;
    const bodyEnd = findMatchingBrace(masked, bodyStart);

    if (bodyEnd === -1) {
      continue;
    }

    const key = `${bodyStart}:${bodyEnd}`;
    if (seen.has(key)) {
      continue;
    }

    const derivedName = getName(match, match.index, source) || `anonymous@${lineFromIndex(match.index, lineStarts)}`;
    if (!derivedName || CONTROL_KEYWORDS.has(derivedName)) {
      continue;
    }

    seen.add(key);
    candidates.push({
      name: derivedName,
      kind,
      mode,
      headerStart: match.index,
      bodyStart,
      bodyEnd,
      line: lineFromIndex(match.index, lineStarts),
    });
  }
}

function detectUnsupportedFunctions(masked, lineStarts, detectedFunctions) {
  const skipped = [];
  const seen = new Set(detectedFunctions.map((item) => `${item.line}:${item.name}`));

  const expressionArrow = /\b(?:const|let|var)\s+([A-Za-z_$][\w$]*)\s*=\s*(?:async\s*)?(?:\([^{};]*\)|[A-Za-z_$][\w$]*)\s*=>\s*(?!\{)/g;
  let match;
  while ((match = expressionArrow.exec(masked)) !== null) {
    const name = match[1];
    const line = lineFromIndex(match.index, lineStarts);
    const key = `${line}:${name}`;
    if (seen.has(key)) {
      continue;
    }
    seen.add(key);
    skipped.push({
      name,
      line,
      mode: "unsupported",
      reason: "Expression-body arrow functions are outside v1 support.",
    });
  }

  const computedMethod = /\[[^\]]+\]\s*\([^(){};]*\)\s*\{/g;
  while ((match = computedMethod.exec(masked)) !== null) {
    const line = lineFromIndex(match.index, lineStarts);
    const key = `${line}:computed-method`;
    if (seen.has(key)) {
      continue;
    }
    seen.add(key);
    skipped.push({
      name: "computed-method",
      line,
      mode: "unsupported",
      reason: "Computed property methods are outside v1 support.",
    });
  }

  return skipped.sort((left, right) => left.line - right.line || left.name.localeCompare(right.name));
}

function computeComplexity(masked, candidate) {
  let segment = masked.slice(candidate.bodyStart + 1, candidate.bodyEnd);

  for (const child of candidate.children) {
    const relativeStart = Math.max(0, child.headerStart - (candidate.bodyStart + 1));
    const relativeEnd = Math.min(segment.length, child.bodyEnd - candidate.bodyStart);
    segment = replaceRangeWithSpaces(segment, relativeStart, relativeEnd);
  }

  let complexity = 1;
  complexity += countRegex(segment, /\bif\s*\(/g);
  complexity += countRegex(segment, /\bfor(?:\s+await)?\s*\(/g);
  complexity += countRegex(segment, /\bwhile\s*\(/g);
  complexity += countRegex(segment, /\bcatch\s*\(/g);
  complexity += countRegex(segment, /\bcase\b/g);
  complexity += countLogical(segment, "&&");
  complexity += countLogical(segment, "||");
  complexity += countTernary(segment);

  return complexity;
}

function summarizeFunctions(functions, skippedFunctions) {
  const canonical = functions.filter((item) => item.mode === "canonical");
  const heuristic = functions.filter((item) => item.mode === "heuristic");
  const complexities = canonical.map((item) => item.complexity).sort((left, right) => left - right);
  const aggregateComplexitySum = complexities.reduce((sum, value) => sum + value, 0);
  const maxComplexity = complexities.length > 0 ? complexities[complexities.length - 1] : null;
  const meanComplexity =
    complexities.length > 0 ? Number((aggregateComplexitySum / complexities.length).toFixed(2)) : null;
  const medianComplexity = computeMedian(complexities);
  const bucketDistribution = {
    "1": 0,
    "2-10": 0,
    "11-20": 0,
    "21-50": 0,
    ">50": 0,
  };

  for (const item of canonical) {
    bucketDistribution[item.bucket] += 1;
  }

  return {
    successfulFunctionCount: canonical.length,
    heuristicFunctionCount: heuristic.length,
    skippedFunctionCount: skippedFunctions.length,
    aggregateComplexitySum,
    maxComplexity,
    meanComplexity,
    medianComplexity,
    bucketDistribution,
  };
}

function buildSliceResult(scope, label, fileResults, top) {
  const canonicalFunctions = [];
  const allSkippedFunctions = [];
  const fileSummaries = [];
  const skippedFiles = [];

  for (const fileResult of fileResults) {
    const fileSummary = {
      path: fileResult.relativePath,
      status: fileResult.status,
      warnings: fileResult.warnings,
      successfulFunctionCount: fileResult.summary.successfulFunctionCount,
      heuristicFunctionCount: fileResult.summary.heuristicFunctionCount,
      skippedFunctionCount: fileResult.summary.skippedFunctionCount,
      aggregateComplexitySum: fileResult.summary.aggregateComplexitySum,
      maxComplexity: fileResult.summary.maxComplexity,
      meanComplexity: fileResult.summary.meanComplexity,
      medianComplexity: fileResult.summary.medianComplexity,
      bucketDistribution: fileResult.summary.bucketDistribution,
      hotspotDensity: computeHotspotDensity(fileResult.functions),
    };

    fileSummaries.push(fileSummary);

    for (const item of fileResult.functions) {
      if (item.mode === "canonical") {
        canonicalFunctions.push({
          ...item,
          path: fileResult.relativePath,
        });
      }
    }

    for (const skipped of fileResult.skippedFunctions) {
      allSkippedFunctions.push({
        ...skipped,
        path: fileResult.relativePath,
      });
    }

    if (fileResult.status !== "analyzed") {
      skippedFiles.push({
        path: fileResult.relativePath,
        reason: fileResult.warnings.join(" ") || "File was not analyzed.",
      });
    }
  }

  const complexities = canonicalFunctions
    .map((item) => item.complexity)
    .sort((left, right) => left - right);

  const bucketDistribution = {
    "1": 0,
    "2-10": 0,
    "11-20": 0,
    "21-50": 0,
    ">50": 0,
  };

  for (const item of canonicalFunctions) {
    bucketDistribution[item.bucket] += 1;
  }

  const aggregateComplexitySum = complexities.reduce((sum, value) => sum + value, 0);
  const topFunctions = [...canonicalFunctions]
    .sort((left, right) => {
      if (right.complexity !== left.complexity) {
        return right.complexity - left.complexity;
      }
      if (left.path !== right.path) {
        return left.path.localeCompare(right.path);
      }
      return left.line - right.line;
    })
    .slice(0, top);

  const topFiles = [...fileSummaries]
    .sort((left, right) => {
      if (right.hotspotDensity !== left.hotspotDensity) {
        return right.hotspotDensity - left.hotspotDensity;
      }
      if ((right.maxComplexity || 0) !== (left.maxComplexity || 0)) {
        return (right.maxComplexity || 0) - (left.maxComplexity || 0);
      }
      if (right.aggregateComplexitySum !== left.aggregateComplexitySum) {
        return right.aggregateComplexitySum - left.aggregateComplexitySum;
      }
      return left.path.localeCompare(right.path);
    })
    .slice(0, top);

  return {
    scope,
    label,
    rulesVersion: "mccabe-js-ts-v1",
    fileSummaries,
    skippedFiles,
    skippedFunctions: allSkippedFunctions,
    summary: {
      analyzedFileCount: fileResults.filter((item) => item.status === "analyzed").length,
      skippedFileCount: skippedFiles.length,
      successfulFunctionCount: canonicalFunctions.length,
      heuristicFunctionCount: fileResults.reduce(
        (sum, item) => sum + item.summary.heuristicFunctionCount,
        0,
      ),
      skippedFunctionCount: allSkippedFunctions.length,
      aggregateComplexitySum,
      maxComplexity: complexities.length > 0 ? complexities[complexities.length - 1] : null,
      meanComplexity:
        complexities.length > 0 ? Number((aggregateComplexitySum / complexities.length).toFixed(2)) : null,
      medianComplexity: computeMedian(complexities),
      bucketDistribution,
    },
    topFunctions,
    topFiles,
  };
}

function collectRepoFiles(rootPath) {
  const results = [];
  const pending = [rootPath];

  while (pending.length > 0) {
    const current = pending.pop();
    const stats = fs.statSync(current);

    if (stats.isDirectory()) {
      const name = path.basename(current);
      if (IGNORED_DIRECTORIES.has(name)) {
        continue;
      }
      const entries = fs.readdirSync(current, { withFileTypes: true });
      for (const entry of entries) {
        pending.push(path.join(current, entry.name));
      }
      continue;
    }

    if (SUPPORTED_EXTENSIONS.has(path.extname(current).toLowerCase())) {
      results.push(current);
    }
  }

  return results.sort();
}

function buildLineStarts(source) {
  const starts = [0];
  for (let index = 0; index < source.length; index += 1) {
    if (source[index] === "\n") {
      starts.push(index + 1);
    }
  }
  return starts;
}

function lineFromIndex(index, lineStarts) {
  let low = 0;
  let high = lineStarts.length - 1;

  while (low <= high) {
    const middle = Math.floor((low + high) / 2);
    if (lineStarts[middle] <= index) {
      low = middle + 1;
    } else {
      high = middle - 1;
    }
  }

  return high + 1;
}

function findMatchingBrace(masked, openIndex) {
  let depth = 0;
  for (let index = openIndex; index < masked.length; index += 1) {
    const char = masked[index];
    if (char === "{") {
      depth += 1;
    } else if (char === "}") {
      depth -= 1;
      if (depth === 0) {
        return index;
      }
    }
  }
  return -1;
}

function maskSource(source) {
  const chars = source.split("");
  let state = "code";

  for (let index = 0; index < chars.length; index += 1) {
    const char = chars[index];
    const next = chars[index + 1];

    if (state === "code") {
      if (char === "/" && next === "/") {
        chars[index] = " ";
        chars[index + 1] = " ";
        state = "line-comment";
        index += 1;
        continue;
      }
      if (char === "/" && next === "*") {
        chars[index] = " ";
        chars[index + 1] = " ";
        state = "block-comment";
        index += 1;
        continue;
      }
      if (char === "'") {
        chars[index] = " ";
        state = "single";
        continue;
      }
      if (char === '"') {
        chars[index] = " ";
        state = "double";
        continue;
      }
      if (char === "`") {
        chars[index] = " ";
        state = "template";
      }
      continue;
    }

    if (state === "line-comment") {
      if (char !== "\n") {
        chars[index] = " ";
      } else {
        state = "code";
      }
      continue;
    }

    if (state === "block-comment") {
      if (char !== "\n") {
        chars[index] = " ";
      }
      if (char === "*" && next === "/") {
        chars[index] = " ";
        chars[index + 1] = " ";
        state = "code";
        index += 1;
      }
      continue;
    }

    if (state === "single") {
      if (char !== "\n") {
        chars[index] = " ";
      }
      if (char === "\\" && next) {
        chars[index + 1] = chars[index + 1] === "\n" ? "\n" : " ";
        index += 1;
        continue;
      }
      if (char === "'") {
        state = "code";
      }
      continue;
    }

    if (state === "double") {
      if (char !== "\n") {
        chars[index] = " ";
      }
      if (char === "\\" && next) {
        chars[index + 1] = chars[index + 1] === "\n" ? "\n" : " ";
        index += 1;
        continue;
      }
      if (char === '"') {
        state = "code";
      }
      continue;
    }

    if (state === "template") {
      if (char !== "\n") {
        chars[index] = " ";
      }
      if (char === "\\" && next) {
        chars[index + 1] = chars[index + 1] === "\n" ? "\n" : " ";
        index += 1;
        continue;
      }
      if (char === "`") {
        state = "code";
      }
    }
  }

  return chars.join("");
}

function countRegex(text, pattern) {
  let count = 0;
  let match;
  while ((match = pattern.exec(text)) !== null) {
    count += 1;
  }
  return count;
}

function countLogical(text, token) {
  let count = 0;
  for (let index = 0; index < text.length - 1; index += 1) {
    if (text.slice(index, index + 2) !== token) {
      continue;
    }
    if (text[index + 2] === "=") {
      continue;
    }
    count += 1;
  }
  return count;
}

function countTernary(text) {
  let count = 0;
  for (let index = 0; index < text.length; index += 1) {
    if (text[index] !== "?") {
      continue;
    }
    const previous = text[index - 1];
    const next = text[index + 1];
    if (previous === "?" || next === "?" || next === ".") {
      continue;
    }
    count += 1;
  }
  return count;
}

function classifyBucket(complexity) {
  if (complexity <= 1) {
    return "1";
  }
  if (complexity <= 10) {
    return "2-10";
  }
  if (complexity <= 20) {
    return "11-20";
  }
  if (complexity <= 50) {
    return "21-50";
  }
  return ">50";
}

function computeMedian(values) {
  if (values.length === 0) {
    return null;
  }
  const middle = Math.floor(values.length / 2);
  if (values.length % 2 === 1) {
    return values[middle];
  }
  return Number(((values[middle - 1] + values[middle]) / 2).toFixed(2));
}

function computeHotspotDensity(functions) {
  const canonical = functions.filter((item) => item.mode === "canonical");
  if (canonical.length === 0) {
    return 0;
  }
  const hotspots = canonical.filter((item) => item.complexity > 10).length;
  return Number((hotspots / canonical.length).toFixed(4));
}

function replaceRangeWithSpaces(text, start, end) {
  if (end <= start) {
    return text;
  }
  return `${text.slice(0, start)}${" ".repeat(end - start)}${text.slice(end)}`;
}

function dedupe(values) {
  return [...new Set(values)];
}

function printText(result) {
  if (result.scope === "file") {
    const file = result.file;
    console.log(`Scope: file`);
    console.log(`Target: ${file.relativePath}`);
    console.log(`Canonical functions: ${file.summary.successfulFunctionCount}`);
    console.log(`Heuristic functions: ${file.summary.heuristicFunctionCount}`);
    console.log(`Skipped functions: ${file.summary.skippedFunctionCount}`);
    console.log(`Aggregate complexity sum: ${file.summary.aggregateComplexitySum}`);
    console.log(`Max complexity: ${file.summary.maxComplexity ?? "-"}`);
    console.log(`Mean complexity: ${file.summary.meanComplexity ?? "-"}`);
    console.log(`Median complexity: ${file.summary.medianComplexity ?? "-"}`);
    for (const fn of file.functions) {
      console.log(`- ${fn.name} @ line ${fn.line}: ${fn.complexity} [${fn.bucket}] (${fn.mode})`);
    }
    for (const skipped of file.skippedFunctions) {
      console.log(`- ${skipped.name} @ line ${skipped.line}: skipped (${skipped.reason})`);
    }
    return;
  }

  console.log(`Scope: ${result.scope}`);
  console.log(`Label: ${result.label}`);
  console.log(`Analyzed files: ${result.summary.analyzedFileCount}`);
  console.log(`Skipped files: ${result.summary.skippedFileCount}`);
  console.log(`Canonical functions: ${result.summary.successfulFunctionCount}`);
  console.log(`Heuristic functions: ${result.summary.heuristicFunctionCount}`);
  console.log(`Skipped functions: ${result.summary.skippedFunctionCount}`);
  console.log(`Aggregate complexity sum: ${result.summary.aggregateComplexitySum}`);
  console.log(`Max complexity: ${result.summary.maxComplexity ?? "-"}`);
  console.log(`Mean complexity: ${result.summary.meanComplexity ?? "-"}`);
  console.log(`Median complexity: ${result.summary.medianComplexity ?? "-"}`);
  console.log(`Top functions:`);
  for (const fn of result.topFunctions) {
    console.log(`- ${fn.path}:${fn.line} ${fn.name} => ${fn.complexity} [${fn.bucket}]`);
  }
  console.log(`Top files:`);
  for (const file of result.topFiles) {
    console.log(
      `- ${file.path}: density=${file.hotspotDensity}, max=${file.maxComplexity ?? "-"}, sum=${file.aggregateComplexitySum}`,
    );
  }
}

main();
