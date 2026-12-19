import { defineConfig, devices } from '@playwright/test';

// Browser tests for the whole Ishtirak app. Run with: npx playwright test
export default defineConfig({
  testDir: './tests/e2e',
  timeout: 60_000,
  expect: { timeout: 15_000 },
  retries: process.env.CI ? 1 : 0,
  // php artisan serve answers one request at a time, so run one test at a time
  workers: 1,
  reporter: process.env.CI ? [['list'], ['html', { open: 'never' }]] : [['list'], ['html', { open: 'never' }]],

  use: {
    baseURL: 'http://127.0.0.1:8000',
    trace: 'retain-on-failure',
    screenshot: 'only-on-failure',
  },

  projects: [
    // 1. Logs in once per role and saves the session (the app allows only 20 logins a minute)
    { name: 'setup', testMatch: /auth\.setup\.js/ },

    // 2. Everything on a desktop browser
    {
      name: 'desktop',
      use: { ...devices['Desktop Chrome'] },
      dependencies: ['setup'],
      testIgnore: [/auth\.setup\.js/, /mobile\.spec\.js/],
    },

    // 3. The meter reader's page on a phone screen
    {
      name: 'phone',
      use: { ...devices['Pixel 7'] },
      dependencies: ['setup'],
      testMatch: /mobile\.spec\.js/,
    },
  ],

  // Playwright starts the Laravel app by itself
  webServer: {
    command: 'php artisan serve --host=127.0.0.1 --port=8000',
    url: 'http://127.0.0.1:8000/login',
    reuseExistingServer: !process.env.CI,
    timeout: 120_000,
  },
});
