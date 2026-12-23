import { users } from '../data/users';
import { getOrders } from '../services/orderStore';
import { confirmAction } from '../modules/confirmModal';
import { renderRows } from '../components/dataTable';
import { STATUS_LABEL, formatDateTime, formatRupiah, label } from '../utils/order';

const DAYS = 7;
const ORDERS_KEY = 'rr_orders_v1';

// 'YYYY-MM-DD' menurut zona waktu lokal
const dayKey = (date) => date.toLocaleDateString('sv-SE');

function buildSalesByDay(orders) {
    const formatter = new Intl.DateTimeFormat('id-ID', { weekday: 'short' });
    const days = [];

    for (let i = DAYS - 1; i >= 0; i -= 1) {
        const d = new Date();
        d.setDate(d.getDate() - i);
        days.push({ key: dayKey(d), label: formatter.format(d), total: 0 });
    }

    orders
        .filter(o => o.payment_status === 'paid') // hanya yang sudah dibayar
        .forEach((o) => {
            const day = days.find(x => x.key === dayKey(new Date(o.created_at)));
            if (day) day.total += o.total_price;
        });

    return days;
}

function renderChart(container, days) {
    const max = Math.max(...days.map(d => d.total), 1);
    const frag = document.createDocumentFragment();

    days.forEach((d) => {
        const col = document.createElement('div');
        col.className = 'rr-bar-col';
        col.title = `${d.label}: ${formatRupiah(d.total)}`;

        const track = document.createElement('div');
        track.className = 'rr-bar-track';
        const bar = document.createElement('div');
        bar.className = 'rr-bar';
        bar.style.height = `${Math.round((d.total / max) * 100)}%`;
        track.appendChild(bar);

        const text = document.createElement('small');
        text.className = 'text-secondary';
        text.textContent = d.label;

        const sr = document.createElement('span');
        sr.className = 'visually-hidden';
        sr.textContent = formatRupiah(d.total);

        col.append(track, text, sr);
        frag.appendChild(col);
    });

    container.replaceChildren(frag);
}

function buildActivities(orders) {
    return orders
        .flatMap(o => o.status_history.map(h => ({ ...h, order_code: o.order_code })))
        .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
        .slice(0, 8);
}

export default function init() {
    const root = document.querySelector('[data-page="admin-dashboard"]');
    const $ = (sel) => root.querySelector(sel);

    const render = () => {
        const orders = getOrders();

        const customers = users.filter(u => u.role === 'customer').length;
        const sales = orders
            .filter(o => o.payment_status === 'paid')
            .reduce((sum, o) => sum + o.total_price, 0);

        $('#stat-users').textContent = String(users.length);
        $('#stat-customers').textContent = String(customers);
        $('#stat-staff').textContent = String(users.length - customers);
        $('#stat-orders').textContent = String(orders.length);
        $('#stat-sales').textContent = formatRupiah(sales);

        renderChart($('#sales-chart'), buildSalesByDay(orders));

        renderRows($('#activity-body'), buildActivities(orders), [
            { render: (a) => formatDateTime(a.created_at) },
            { key: 'order_code' },
            { render: (a) => label(STATUS_LABEL, a.new_status) },
            { key: 'changed_by' },
        ], 'Belum ada aktivitas.');
    };

    // Alat bantu fase demo (dihapus saat backend terhubung)
    $('#reset-demo').addEventListener('click', async () => {
        const ok = await confirmAction({
            title: 'Reset data demo?',
            message: 'Semua pesanan demo di browser ini akan dihapus.',
            confirmText: 'Ya, reset',
        });
        if (!ok) return;
        try {
            localStorage.removeItem(ORDERS_KEY);
        } catch {
            // abaikan
        }
        render();
    });

    window.addEventListener('storage', render);
    render();
}
