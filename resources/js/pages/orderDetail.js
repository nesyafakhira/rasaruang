import { getOrderById } from '../services/orderStore';
import { fillOrderMeta } from '../components/orderMeta';
import { renderOrderItems } from '../components/orderItems';

export default function init() {
    const root = document.querySelector('[data-page="order-detail"]');
    const $ = (sel) => root.querySelector(sel);

    const id = Number.parseInt(root.dataset.orderId, 10);
    const order = getOrderById(id);

    if (!order) {
        $('#od-not-found').classList.remove('d-none');
        return;
    }

    fillOrderMeta(root, order);
    renderOrderItems($('#od-items'), order.items);
    $('#od-tracking').href = `/orders/${order.id}/tracking`;

    if (order.status === 'cancelled') {
        $('#od-cancel-reason').textContent = order.cancellation_reason
            ? `Alasan: ${order.cancellation_reason}`
            : 'Tanpa alasan yang dicatat.';
        $('#od-cancelled').classList.remove('d-none');
    }

    $('#od-content').classList.remove('d-none');
}
