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

export async function retryLoad(load: () => Promise<string>, attempts: number): Promise<string> {
  let count = 0;

  while (count < attempts) {
    try {
      return await load();
    } catch (error) {
      count += 1;
    }
  }

  return "failed";
}
