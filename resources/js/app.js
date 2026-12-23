import 'bootstrap/js/dist/collapse'; // hanya yang dipakai (navbar toggler)
import { initCartBadge } from './modules/cart';

// Code splitting: modul halaman hanya diunduh saat halaman itu dibuka
const pages = {
    catalog: () => import('./pages/catalog'),
    'menu-detail': () => import('./pages/menuDetail'),
    rasamatch: () => import('./pages/rasamatch'),
    auth: () => import('./pages/auth'),
    cart: () => import('./pages/cart'),
    checkout: () => import('./pages/checkout'),
    'order-success': () => import('./pages/orderSuccess'),
    'order-tracking': () => import('./pages/orderTracking'),
    'order-history': () => import('./pages/orderHistory'),
    'order-detail': () => import('./pages/orderDetail'),
    profile: () => import('./pages/profile'),
    'admin-dashboard': () => import('./pages/adminDashboard'),
};

document.addEventListener('DOMContentLoaded', async () => {
    initCartBadge();

    if (document.querySelector('[data-shell="dashboard"]')) {
        (await import('./shells/dashboard')).default();
    }

    const key = document.querySelector('[data-page]')?.dataset.page;
    if (key && Object.hasOwn(pages, key)) {
        const module = await pages[key]();
        module.default();
    }
});
