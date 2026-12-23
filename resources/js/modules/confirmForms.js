import { confirmAction } from './confirmModal';

/** <form data-confirm="Pesan"> menampilkan modal konfirmasi sebelum dikirim (event delegation, aman untuk konten polling). */
export function initConfirmForms() {
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        const message = form instanceof HTMLFormElement ? form.dataset.confirm : null;
        if (!message || form.dataset.confirmed) return;

        e.preventDefault();
        const ok = await confirmAction({ title: 'Konfirmasi', message, confirmText: form.dataset.confirmText || 'Ya, lanjutkan', variant: form.dataset.variant || 'danger' });
        if (ok) {
            form.dataset.confirmed = '1';
            form.requestSubmit(e.submitter ?? undefined);
        }
    });
}
