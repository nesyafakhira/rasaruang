import { test } from '@e2e-dev/web';
import { expect } from 'e2e';

test('menu catalog shows seeded menus', async ({ app, screen }) => {
  await app.open('/menu');

  await expect(screen.getByRole('heading', 'Nasi Goreng Spesial')).toBeVisible();
  await expect(screen.getByRole('heading', 'Es Teh Manis')).toBeVisible();
});

test('menu search filters the catalog', async ({ app, screen }) => {
  await app.open('/menu');
  await screen.getByPlaceholder('Cari menu...').fill('Nasi');

  await expect(screen.getByRole('heading', 'Nasi Goreng Spesial')).toBeVisible();
  await expect(screen.getByRole('heading', 'Es Teh Manis')).toBeHidden();
});
