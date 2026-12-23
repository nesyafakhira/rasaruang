import 'bootstrap/js/dist/collapse'; // hanya yang dipakai (navbar toggler)
import { initCartBadge, clearCart } from './modules/cart';
import { initLiveRegions } from './modules/liveRegion';
import { initConfirmForms } from './modules/confirmForms';

// Code splitting: modul halaman hanya diunduh saat halaman itu dibuka
const pages = {
    catalog: () => import('./pages/catalog'),
    'menu-detail': () => import('./pages/menuDetail'),
    rasamatch: () => import('./pages/rasamatch'),
    auth: () => import('./pages/auth'),
    cart: () => import('./pages/cart'),
    checkout: () => import('./pages/checkout'),
};

document.addEventListener('DOMContentLoaded', async () => {
    initCartBadge();
    initLiveRegions();
    initConfirmForms();

    // Halaman "pesanan berhasil": keranjang browser dikosongkan setelah server menyimpan pesanan
    if (document.querySelector('[data-clear-cart]')) clearCart();

    if (document.querySelector('[data-shell="dashboard"]')) {
        (await import('./shells/dashboard')).default();
    }

    const key = document.querySelector('[data-page]')?.dataset.page;
    if (key && Object.hasOwn(pages, key)) {
        const module = await pages[key]();
        module.default();
    }
});
