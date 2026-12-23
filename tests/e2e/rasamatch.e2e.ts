import { test } from '@e2e-dev/web';
import { expect } from 'e2e';

test('RasaMatch recommends menus within budget', async ({ app, screen }) => {
  await app.open('/rasamatch');
  await screen.getByLabel('Budget maksimum (Rp)').fill('30000');
  await screen.getByRole('button', 'Cari Rekomendasi').tap();

  await expect(screen.getByText(/5 menu cocok untuk budget/)).toBeVisible();
  await expect(screen.getByRole('heading', 'Nasi Goreng Spesial')).toBeVisible();
});

test('RasaMatch suggests a higher budget when nothing matches', async ({ app, screen }) => {
  await app.open('/rasamatch');
  await screen.getByLabel('Budget maksimum (Rp)').fill('1000');
  await screen.getByRole('button', 'Cari Rekomendasi').tap();

  await expect(screen.getByRole('alert')).toContainText('Coba naikkan budget minimal');
});
