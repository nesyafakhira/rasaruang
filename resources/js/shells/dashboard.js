import 'bootstrap/js/dist/offcanvas';

export default function init() {
    const note = document.getElementById('demo-note');

    // Form bertanda data-demo (logout) tidak dikirim selama backend belum ada
    document.querySelectorAll('form[data-demo]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            note?.classList.remove('d-none');
        });
    });
}
