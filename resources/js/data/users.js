// Dummy data. Field = kolom tabel `users` (tanpa password).
export const users = Object.freeze([
    { id: 1, name: 'Admin Utama',   email: 'admin@rasaruang.test',   role: 'administrator', is_active: true },
    { id: 2, name: 'Budi Manager',  email: 'manager@rasaruang.test', role: 'manager',       is_active: true },
    { id: 3, name: 'Sari Kasir',    email: 'kasir@rasaruang.test',   role: 'cashier',       is_active: true },
    { id: 4, name: 'Joko Dapur',    email: 'dapur@rasaruang.test',   role: 'kitchen_staff', is_active: true },
    { id: 5, name: 'Customer Demo', email: 'customer@example.com',   role: 'customer',      is_active: true },
    { id: 6, name: 'Rina Putri',    email: 'rina@example.com',       role: 'customer',      is_active: true },
    { id: 7, name: 'Dodi Pratama',  email: 'dodi@example.com',       role: 'customer',      is_active: false },
]);
