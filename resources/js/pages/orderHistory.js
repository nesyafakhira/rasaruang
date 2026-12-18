import { getOrders } from '../services/orderStore';
import { fillOrderMeta } from '../components/orderMeta';
import { STATUS_LABEL } from '../utils/order';

const PAGE_SIZE = 5;

export default function init() {
    const root = document.querySelector('[data-page="order-history"]');
    const $ = (sel) => root.querySelector(sel);

    const list = $('#oh-list');
    const tpl = $('#order-row-tpl');
    const empty = $('#oh-empty');
    const pager = $('#oh-pager');
    const select = $('#oh-status');
    const prev = $('#oh-prev');
    const next = $('#oh-next');

    const state = { status: '', page: 1 };

    Object.entries(STATUS_LABEL).forEach(([value, text]) => {
        const opt = document.createElement('option');
        opt.value = value;
        opt.textContent = text;
        select.appendChild(opt);
    });

    const render = () => {
        const all = getOrders();
        const filtered = all.filter(o => !state.status || o.status === state.status);
        const pages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
        state.page = Math.min(state.page, pages);

        const slice = filtered.slice((state.page - 1) * PAGE_SIZE, state.page * PAGE_SIZE);

        const frag = document.createDocumentFragment();
        slice.forEach((order) => {
            const node = tpl.content.firstElementChild.cloneNode(true);
            fillOrderMeta(node, order);
            node.querySelector('[data-detail]').href = `/orders/${order.id}`;
            frag.appendChild(node);
        });
        list.replaceChildren(frag);

        const isEmpty = filtered.length === 0;
        empty.classList.toggle('d-none', !isEmpty);
        $('#oh-empty-text').textContent = all.length === 0
            ? 'Kamu belum pernah memesan.'
            : 'Tidak ada pesanan dengan status ini.';
        $('#oh-empty-cta').classList.toggle('d-none', all.length !== 0);

        pager.classList.toggle('d-none', pages <= 1);
        $('#oh-page').textContent = `Halaman ${state.page} dari ${pages}`;
        prev.disabled = state.page <= 1;
        next.disabled = state.page >= pages;
    };

    select.addEventListener('change', () => {
        state.status = select.value;
        state.page = 1;
        render();
    });
    prev.addEventListener('click', () => { state.page -= 1; render(); });
    next.addEventListener('click', () => { state.page += 1; render(); });

    render();
}
