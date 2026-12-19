import { test, expect } from '@playwright/test';
import { login } from './users.js';

test.describe('Login and logout', () => {
  test('the login page has no public sign-up link', async ({ page }) => {
    await page.goto('/login');
    await expect(page.getByLabel('Email or phone number')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Log in' })).toBeVisible();
    await expect(page.getByRole('link', { name: /register|sign up/i })).toHaveCount(0);
  });

  test('a wrong password is refused', async ({ page }) => {
    await login(page, 'office@ishtirak.test', 'wrong-password');
    await expect(page).toHaveURL(/\/login$/);
    await expect(page.getByText('Wrong email/phone or password, or the account is disabled.')).toBeVisible();
  });

  test('a visitor who is not logged in is sent to the login page', async ({ page }) => {
    await page.goto('/dashboard');
    await expect(page).toHaveURL(/\/login$/);
  });

  test('logging out ends the session', async ({ page }) => {
    await login(page, 'reader.b@ishtirak.test');
    await expect(page).toHaveURL(/\/home$/);
    await page.getByRole('button', { name: 'Log out' }).click();
    await expect(page).toHaveURL(/\/login$/);

    await page.goto('/home');
    await expect(page).toHaveURL(/\/login$/);
  });

  test('login is blocked after five wrong passwords', async ({ page }) => {
    for (let i = 0; i < 5; i++) {
      await login(page, 'collector@ishtirak.test', 'wrong-password');
    }
    await login(page, 'collector@ishtirak.test'); // right password, still refused
    await expect(page).toHaveURL(/\/login$/);
    await expect(page.getByText(/Too many login attempts/)).toBeVisible();
  });
});
