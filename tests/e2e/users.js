// Demo accounts created by DatabaseSeeder / SubscriberSeeder. Password: "password".
export const PASSWORD = 'password';

export const USERS = {
  owner: { email: 'owner@ishtirak.test', file: 'tests/e2e/.auth/owner.json' },
  office: { email: 'office@ishtirak.test', file: 'tests/e2e/.auth/office.json' },
  collector: { email: 'collector@ishtirak.test', file: 'tests/e2e/.auth/collector.json' },
  reader: { email: 'reader.a@ishtirak.test', file: 'tests/e2e/.auth/reader.json' },
};

export async function login(page, email, password = PASSWORD) {
  await page.goto('/login');
  await page.getByLabel('Email or phone number').fill(email);
  await page.getByLabel('Password', { exact: true }).fill(password);
  await page.getByRole('button', { name: 'Log in' }).click();
}
