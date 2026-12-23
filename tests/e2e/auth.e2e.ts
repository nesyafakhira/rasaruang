import { test } from '@e2e-dev/web';
import { credentials, expect } from 'e2e';

test('guest is redirected from orders to login', async ({ app, screen, browser }) => {
  await app.open('/orders');

  await expect(browser).toHaveURL('/login');
  await expect(screen.getByRole('heading', 'Masuk')).toBeVisible();
});

test('customer signs in and opens order history', async ({ app, screen, browser }) => {
  const customer = credentials.user('customer');

  await app.open('/login');
  await screen.getByLabel('Email').fill(customer.username);
  await screen.getByLabel('Password').fill(customer.password);
  await screen.getByRole('button', 'Masuk').tap();
  await screen.getByRole('link', 'Pesanan').waitFor();
  await screen.getByRole('link', 'Pesanan').tap();

  await expect(browser).toHaveURL('/orders');
  await expect(screen.getByRole('heading', 'Riwayat Pesanan')).toBeVisible();
});
