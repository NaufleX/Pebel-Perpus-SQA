export function summarize(items: number[], enabled: boolean): number {
  let total = 0;

  for (const item of items) {
    if (enabled && item > 0) {
      total += item;
    }
  }

  switch (items.length) {
    case 0:
      return total;
    case 1:
      return total + 1;
    default:
      return total + 2;
  }
}
