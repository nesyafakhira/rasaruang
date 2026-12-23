import { test } from '@e2e-dev/web';
import { expect } from 'e2e';

test('homepage opens', async ({ app, screen }) => {
  await app.open('/');

  await expect(screen.getByRole('heading', 'Rasa yang pas, ruang yang hangat.')).toBeVisible();
});
