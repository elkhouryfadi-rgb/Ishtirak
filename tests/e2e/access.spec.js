import { test, expect } from '@playwright/test';
import { USERS } from './users.js';

// Every page, its heading, and who may open it (from config/pages.php)
const PAGES = {
  '/dashboard': 'Hello',
  '/customers': 'Subscribers',
  '/routes': 'Routes',
  '/billing': 'Billing',
  '/payments': 'Payments',
  '/tariff': 'Tariff',
  '/signup': 'Sign up a user',
  '/reader': 'Ready for your round?',
};

const ROLES = {
  owner: {
    label: 'Owner',
    tiles: ['Dashboard', 'Subscribers', 'Routes', 'Billing', 'Payments', 'Tariff', 'Sign up a user'],
    allowed: ['/dashboard', '/customers', '/routes', '/billing', '/payments', '/tariff', '/signup'],
  },
  office: {
    label: 'Office staff',
    tiles: ['Dashboard', 'Subscribers', 'Routes', 'Billing', 'Payments', 'Tariff'],
    allowed: ['/dashboard', '/customers', '/routes', '/billing', '/payments', '/tariff'],
  },
  collector: {
    label: 'Collector',
    tiles: ['Payments'],
    allowed: ['/payments'],
  },
  reader: {
    label: 'Reader',
    tiles: ['Readings'],
    allowed: ['/reader'],
  },
};

for (const [role, rules] of Object.entries(ROLES)) {
  test.describe(`${rules.label}`, () => {
    test.use({ storageState: USERS[role].file });

    test('the home page shows the role and only the allowed pages', async ({ page }) => {
      await page.goto('/home');
      await expect(page.getByText(`Role: ${rules.label}`)).toBeVisible();
      await expect(page.locator('nav.tiles a')).toHaveText(rules.tiles);
    });

    for (const url of rules.allowed) {
      test(`can open ${url}`, async ({ page }) => {
        const response = await page.goto(url);
        expect(response?.status()).toBe(200);
        await expect(page.getByRole('heading', { level: 1 })).toContainText(PAGES[url]);
      });
    }

    for (const url of Object.keys(PAGES).filter((u) => !rules.allowed.includes(u))) {
      test(`is refused at ${url}`, async ({ page }) => {
        const response = await page.goto(url);
        expect(response?.status()).toBe(403);
      });
    }

    test('can open the change-password page', async ({ page }) => {
      await page.goto('/password');
      await expect(page.getByRole('heading', { level: 1 })).toContainText('Change password');
    });
  });
}

test.describe('Security checks', () => {
  test.use({ storageState: USERS.owner.file });

  test('any /admin address is blocked, even for the owner', async ({ page }) => {
    const response = await page.goto('/admin');
    expect(response?.status()).toBe(403);
  });

  test('the dashboard greets the signed-in user', async ({ page }) => {
    await page.goto('/dashboard');
    await expect(page.getByRole('heading', { level: 1 })).toContainText('Demo Owner');
  });

  test('the dashboard shows the collection totals', async ({ page }) => {
    await page.goto('/dashboard');
    for (const label of ['Billed', 'Collected', 'Outstanding']) {
      await expect(page.getByText(label, { exact: true }).first()).toBeVisible();
    }
  });
});

test.describe('Reader API', () => {
  test('with no open billing month, a reader gets a clear "route unavailable" answer', async ({ browser }) => {
    // The demo data has no open billing month, and the reader API needs exactly one.
    const context = await browser.newContext({ storageState: USERS.reader.file });
    const response = await context.request.get('/api/reader/route');
    expect(response.status()).toBe(409);
    const body = await response.json();
    expect(body.code).toBe('ROUTE_UNAVAILABLE');
    await context.close();
  });

  test('a collector cannot read the reader API', async ({ browser }) => {
    const context = await browser.newContext({ storageState: USERS.collector.file });
    const response = await context.request.get('/api/reader/route');
    expect(response.status()).toBe(403);
    await context.close();
  });
});