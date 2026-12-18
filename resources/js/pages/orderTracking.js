import Modal from 'bootstrap/js/dist/modal';
import { getOrderById } from '../services/orderStore';
import { advanceOrder, cancelOrder } from '../services/orderActions';
import { fillOrderMeta } from '../components/orderMeta';
import { renderOrderItems } from '../components/orderItems';
import { STATUS_FLOW, STATUS_LABEL, canCancel, formatDateTime, label } from '../utils/order';

const POLL_MS = 5000;

function renderTimeline(listEl, order) {
    const reached = STATUS_FLOW.indexOf(order.status);
    const frag = document.createDocumentFragment();

    STATUS_FLOW.forEach((step, i) => {
        const done = i < reached || order.status === 'completed';
        const li = document.createElement('li');
        li.className = done ? 'is-done' : i === reached ? 'is-current' : 'is-upcoming';
        if (i === reached) li.setAttribute('aria-current', 'step');

        const dot = document.createElement('span');
        dot.className = 'rr-dot';
        dot.setAttribute('aria-hidden', 'true');

        const title = document.createElement('strong');
        title.textContent = label(STATUS_LABEL, step);

        const time = document.createElement('small');
        time.className = 'd-block text-secondary';
        const entry = [...order.status_history].reverse().find(h => h.new_status === step);
        time.textContent = entry ? formatDateTime(entry.created_at) : '';

        li.append(dot, title, time);
        frag.appendChild(li);
    });

    listEl.replaceChildren(frag);
}

export default function init() {
    const root = document.querySelector('[data-page="order-tracking"]');
    const $ = (sel) => root.querySelector(sel);

    const id = Number.parseInt(root.dataset.orderId, 10);
    const demo = root.hasAttribute('data-demo');

    const content = $('#tr-content');
    const notice = $('#tr-notice');
    const cancelBtn = $('#tr-cancel');
    const advanceBtn = $('#tr-advance');
    const reasonInput = $('#cancel-reason');
    const modal = Modal.getOrCreateInstance($('#cancel-modal'));

    const render = () => {
        const order = getOrderById(id);
        if (!order) {
            content.classList.add('d-none');
            $('#tr-not-found').classList.remove('d-none');
            return;
        }

        fillOrderMeta(root, order);
        renderOrderItems($('#tr-items'), order.items);

        const cancelled = order.status === 'cancelled';
        $('#tr-cancelled').classList.toggle('d-none', !cancelled);
        $('#tr-timeline').classList.toggle('d-none', cancelled);
        if (cancelled) {
            $('#tr-cancel-reason').textContent = order.cancellation_reason
                ? `Alasan: ${order.cancellation_reason}`
                : 'Tanpa alasan yang dicatat.';
        } else {
            renderTimeline($('#tr-timeline'), order);
        }

        cancelBtn.classList.toggle('d-none', !canCancel(order));

        const finished = cancelled || order.status === 'completed';
        $('#tr-demo').classList.toggle('d-none', !demo || finished);

        content.classList.remove('d-none');
    };

    cancelBtn.addEventListener('click', () => modal.show());

    $('#cancel-confirm').addEventListener('click', () => {
        const reason = reasonInput.value.trim().slice(0, 200);
        const { cancelled } = cancelOrder(id, reason);

        modal.hide();
        reasonInput.value = '';
        notice.textContent = cancelled
            ? 'Pesanan dibatalkan.'
            : 'Pesanan sudah diproses dan tidak bisa dibatalkan.';
        render();
    });

    advanceBtn?.addEventListener('click', () => {
        advanceOrder(id);
        notice.textContent = '';
        render();
    });

    // Meniru polling AJAX 5 detik + sinkron antar tab
    setInterval(() => {
        if (!document.hidden) render();
    }, POLL_MS);
    window.addEventListener('storage', render);

    render();
}
