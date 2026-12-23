const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

/**
 * RasaMatch: aturan dihitung di server (App\Services\RecommendationService).
 * Mengembalikan { matches: Menu[], suggestedBudget: number|null }.
 */
export async function fetchRecommendations({ budget, category, spice }) {
    const res = await fetch('/rasamatch/search', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf(),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ budget, category: category || null, spice: spice || null }),
    });

    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return res.json();
}
