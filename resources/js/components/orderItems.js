import { formatRupiah } from '../utils/order';

export function renderOrderItems(listEl, items) {
    const frag = document.createDocumentFragment();

    items.forEach((it) => {
        const li = document.createElement('li');
        li.className = 'd-flex justify-content-between gap-3 py-2 border-bottom';

        const left = document.createElement('div');
        const name = document.createElement('div');
        name.className = 'fw-semibold';
        name.textContent = it.menu_name;
        const meta = document.createElement('small');
        meta.className = 'text-secondary';
        meta.textContent = `${it.quantity} × ${formatRupiah(it.price)}`;
        left.append(name, meta);

        const right = document.createElement('div');
        right.textContent = formatRupiah(it.subtotal);

        li.append(left, right);
        frag.appendChild(li);
    });

    listEl.replaceChildren(frag);
}
