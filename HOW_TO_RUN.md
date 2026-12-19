# Final browser tests for Ishtirak

Copy into the project, keeping the folders:

    playwright.config.js
    tests/e2e/users.js
    tests/e2e/auth.setup.js
    tests/e2e/login.spec.js
    tests/e2e/access.spec.js
    tests/e2e/mobile.spec.js
    .github/workflows/e2e.yml

Add to the end of .gitignore:

    /test-results/
    /playwright-report/
    /tests/e2e/.auth/

Once on your laptop:

    npm install -D @playwright/test
    npx playwright install chromium

Every time you test:

    php artisan migrate:fresh --seed
    npx playwright test

Wait one minute between two runs (the app allows only 20 logins per minute).
See what failed:   npx playwright show-report
Watch the browser: npx playwright test --headed
