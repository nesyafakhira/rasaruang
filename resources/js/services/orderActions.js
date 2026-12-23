import { updateOrder } from './orderStore';
import { STATUS_FLOW, canCancel } from '../utils/order';

const ACTOR = Object.freeze({
    confirmed: 'Kasir',
    preparing: 'Kitchen Staff',
    ready: 'Kitchen Staff',
    completed: 'Kasir',
});

function setStatus(order, next, changedBy, notes = '') {
    order.status_history.push({
        old_status: order.status,
        new_status: next,
        changed_by: changedBy,
        notes,
        created_at: new Date().toISOString(),
    });
    order.status = next;
}

// SIMULASI fase frontend. Di backend, tiap langkah dilakukan Kasir/Kitchen lewat endpoint & middleware role.
export function advanceOrder(id) {
    return updateOrder(id, (order) => {
        const i = STATUS_FLOW.indexOf(order.status);
        if (i < 0 || i === STATUS_FLOW.length - 1) return order;

        const next = STATUS_FLOW[i + 1];
        setStatus(order, next, ACTOR[next]);
        if (next === 'completed') order.payment_status = 'paid'; // tunai diterima saat penyerahan
        return order;
    });
}

// Aturan dicek di sini (bukan hanya di tombol) -> status yang sudah berubah di tab lain tidak bisa dibatalkan
export function cancelOrder(id, reason = '') {
    let cancelled = false;
    const order = updateOrder(id, (o) => {
        if (!canCancel(o)) return o;
        setStatus(o, 'cancelled', 'Customer', reason);
        o.cancellation_reason = reason || null;
        cancelled = true;
        return o;
    });
    return { order, cancelled };
}
