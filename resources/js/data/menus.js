// Data menu disuntikkan server (<script type="application/json" id="rr-menus">). Field = kolom tabel `menus`.
function load(id) {
    try {
        const el = document.getElementById(id);
        const parsed = el ? JSON.parse(el.textContent) : [];
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

export const menus = Object.freeze(load('rr-menus'));
