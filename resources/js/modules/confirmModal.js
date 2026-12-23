import Modal from 'bootstrap/js/dist/modal';

const VARIANTS = ['danger', 'primary', 'success', 'warning'];

/**
 * Tampilkan modal konfirmasi bersama.
 * Contoh: if (await confirmAction({ title: 'Hapus menu?', message: '...', confirmText: 'Ya, hapus' })) { ... }
 */
export function confirmAction(options = {}) {
    const el = document.getElementById('confirm-modal');
    if (!el) return Promise.resolve(false);

    const {
        title = 'Konfirmasi',
        message = 'Lanjutkan tindakan ini?',
        confirmText = 'Ya, lanjutkan',
        variant = 'danger',
    } = options;

    el.querySelector('[data-title]').textContent = title;
    el.querySelector('[data-message]').textContent = message;

    const ok = el.querySelector('[data-confirm]');
    ok.textContent = confirmText;
    ok.className = `btn btn-${VARIANTS.includes(variant) ? variant : 'primary'}`; // whitelist class

    const modal = Modal.getOrCreateInstance(el);

    return new Promise((resolve) => {
        let confirmed = false;

        const onConfirm = () => {
            confirmed = true;
            modal.hide();
        };

        ok.addEventListener('click', onConfirm, { once: true });
        el.addEventListener('hidden.bs.modal', () => {
            ok.removeEventListener('click', onConfirm);
            resolve(confirmed);
        }, { once: true });

        modal.show();
    });
}
