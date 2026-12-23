// Meja tersedia disuntikkan server (<script type="application/json" id="rr-tables">).
function load(id) {
    try {
        const el = document.getElementById(id);
        const parsed = el ? JSON.parse(el.textContent) : [];
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

export const tables = Object.freeze(load('rr-tables'));
