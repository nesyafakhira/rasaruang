/**
 * Polling ringan: elemen [data-live] diperbarui dari HTML halaman yang sama (dirender server,
 * jadi sudah ter-escape). Berhenti saat tab tersembunyi; dilewati saat pengguna sedang mengetik di dalamnya.
 */
export function initLiveRegions() {
    document.querySelectorAll('[data-live]').forEach((region, index) => {
        const interval = Math.max(3000, Number(region.dataset.interval) || 5000);

        const tick = async () => {
            if (document.hidden || region.contains(document.activeElement) && document.activeElement.matches('input, textarea, select')) return;
            try {
                const res = await fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
                    credentials: 'same-origin',
                });
                if (!res.ok) return;
                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const fresh = doc.querySelectorAll('[data-live]')[index];
                if (fresh) region.replaceChildren(...fresh.childNodes);
            } catch {
                // jaringan putus: coba lagi pada interval berikutnya
            }
        };

        setInterval(tick, interval);
    });
}
