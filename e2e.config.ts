import type { E2EConfig } from 'e2e';
import { web } from '@e2e-dev/web';

try {
  process.loadEnvFile('.env');
} catch {
  // .env optional; credentials can come from E2E_USER_CUSTOMER_PASSWORD.
}

const app = {
  url: 'http://127.0.0.1:0',
  command: {
    executable: 'php',
    args: ['artisan', 'serve', '--host=127.0.0.1', '--port={port}'],
    startupTimeout: 60_000,
    log: '.e2e/logs/app.log',
  },
};

export default {
  projectId: 'rasaruang',
  targets: [{ name: 'chromium', engine: web(), app }],
  credentials: {
    customer: {
      username: 'customer@rasaruang.test',
      password: () => process.env.SEED_PASSWORD ?? '',
    },
  },
  workers: 1,
} satisfies E2EConfig;
