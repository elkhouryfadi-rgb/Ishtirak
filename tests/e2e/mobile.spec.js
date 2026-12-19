import { test, expect } from '@playwright/test';
import { USERS } from './users.js';

test.use({ storageState: USERS.reader.file });

test('the reader page works on a phone screen', async ({ page }) => {
  await page.goto('/reader');
  await expect(page.getByRole('heading', { level: 1 })).toBeVisible();

  // Nothing wider than the phone screen (no sideways scrolling)
  const widths = await page.evaluate(() => ({
    page: document.documentElement.scrollWidth,
    screen: window.innerWidth,
  }));
  expect(widths.page).toBeLessThanOrEqual(widths.screen + 1);
});
