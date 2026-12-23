import { rules, validateForm, validateField, liveValidate, setFieldError } from '../modules/validation';
import { initPasswordToggles } from '../modules/passwordToggle';

const { required, email, min, max, password: strongPassword, match } = rules;

const KEY = 'rr_profile_v1';
const DEFAULT_PROFILE = Object.freeze({ name: 'Customer Demo', email: 'customer@example.com' });

const profileSchema = {
    name: [required, min(2), max(100)],
    email: [required, email, max(150)],
};

const passwordSchema = {
    current_password: [required, max(72)],
    password: [required, min(8), max(72), strongPassword],
    password_confirmation: [required, match('password')],
};

function loadProfile() {
    try {
        const p = JSON.parse(localStorage.getItem(KEY));
        return typeof p?.name === 'string' && typeof p?.email === 'string' ? p : DEFAULT_PROFILE;
    } catch {
        return DEFAULT_PROFILE;
    }
}

function saveProfile(profile) {
    try {
        localStorage.setItem(KEY, JSON.stringify(profile));
    } catch {
        // abaikan
    }
}

function notify(el, message) {
    el.textContent = message;
    el.classList.remove('d-none');
}

// Demo: validasi lalu simulasi. Backend: validasi lolos -> form terkirim ke server.
function bindForm(form, schema, { demo, onDemoValid }) {
    liveValidate(form, schema);
    form.addEventListener('submit', (e) => {
        if (!validateForm(form, schema)) {
            e.preventDefault();
            return;
        }
        if (demo) {
            e.preventDefault();
            onDemoValid();
        } else {
            form.querySelector('[type="submit"]').disabled = true;
        }
    });
}

export default function init() {
    const root = document.querySelector('[data-page="profile"]');
    const demo = root.hasAttribute('data-demo');

    const profileForm = root.querySelector('#profile-form');
    const passwordForm = root.querySelector('#password-form');
    const logoutForm = root.querySelector('#logout-form');
    const profileStatus = root.querySelector('#profile-status');
    const passwordStatus = root.querySelector('#password-status');
    const logoutStatus = root.querySelector('#logout-status');

    initPasswordToggles(root);

    // Isi form dengan data tersimpan (nanti diisi Blade dari auth()->user())
    const profile = loadProfile();
    profileForm.elements.namedItem('name').value = profile.name;
    profileForm.elements.namedItem('email').value = profile.email;

    bindForm(profileForm, profileSchema, {
        demo,
        onDemoValid: () => {
            saveProfile({
                name: profileForm.elements.namedItem('name').value.trim(),
                email: profileForm.elements.namedItem('email').value.trim(),
            });
            notify(profileStatus, 'Profil diperbarui (simulasi, tersimpan di browser ini).');
        },
    });

    bindForm(passwordForm, passwordSchema, {
        demo,
        onDemoValid: () => {
            passwordForm.reset();
            [...passwordForm.elements].forEach(el => el.id && setFieldError(el, ''));
            notify(passwordStatus, 'Password diganti (simulasi, tidak disimpan).');
        },
    });

    // Cek ulang konfirmasi bila password baru diubah
    const confirm = passwordForm.elements.namedItem('password_confirmation');
    passwordForm.elements.namedItem('password').addEventListener('input', () => {
        if (confirm.value) validateField(confirm, passwordSchema.password_confirmation);
    });

    logoutForm.addEventListener('submit', (e) => {
        if (!demo) return;
        e.preventDefault();
        notify(logoutStatus, 'Mode demo: logout akan aktif setelah backend terhubung.');
    });
}
