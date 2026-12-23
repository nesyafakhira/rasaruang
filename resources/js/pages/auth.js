import { rules, validateForm, validateField, liveValidate } from '../modules/validation';
import { initPasswordToggles } from '../modules/passwordToggle';

const { required, email, min, max, password: strongPassword, match } = rules;

const schemas = {
    login: {
        email: [required, email, max(150)],
        password: [required, max(72)],
    },
    register: {
        name: [required, min(2), max(100)],
        email: [required, email, max(150)],
        password: [required, min(8), max(72), strongPassword],
        password_confirmation: [required, match('password')],
    },
};

export default function init() {
    const form = document.getElementById('auth-form');
    const schema = schemas[form.dataset.mode];
    if (!schema) return;


    initPasswordToggles(form);
    liveValidate(form, schema);

    // Jika password berubah, cek ulang konfirmasi (bila sudah diisi)
    if (schema.password_confirmation) {
        const confirm = form.elements.namedItem('password_confirmation');
        form.elements.namedItem('password').addEventListener('input', () => {
            if (confirm.value) validateField(confirm, schema.password_confirmation);
        });
    }

    form.addEventListener('submit', (e) => {
        if (!validateForm(form, schema)) {
            e.preventDefault();
            return;
        }
        form.querySelector('[type="submit"]').disabled = true; // cegah klik ganda; validasi resmi di server
    });
}
