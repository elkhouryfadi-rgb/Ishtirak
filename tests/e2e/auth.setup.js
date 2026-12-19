import { test as setup, expect } from '@playwright/test';
import { USERS, login } from './users.js';

// Logs in once as each role and saves the session for the other tests.
for (const [role, user] of Object.entries(USERS)) {
  setup(`log in as ${role}`, async ({ page }) => {
    await login(page, user.email);
    await expect(page).toHaveURL(/\/home$/);
    await expect(page.getByRole('heading', { level: 1 })).toContainText('Welcome');
    await page.context().storageState({ path: user.file });
  });
}
