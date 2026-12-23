<?php

namespace App\Services;

use App\Models\Menu;

/** RasaMatch — aturan identik dengan resources/js/services/rasamatch.js (versi dummy). */
class RecommendationService
{
    public function recommend(int $budget, ?string $category, ?string $spice): array
    {
        $candidates = Menu::query()->with('category')->orderable()
            ->when($category, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('name', $category)))
            ->when($spice, fn ($q) => $q->where('spice_level', $spice))
            ->get();

        $matches = $candidates->filter(fn (Menu $m) => (float) $m->price <= $budget)
            ->sortByDesc(fn (Menu $m) => (float) $m->price)
            ->values();

        $suggested = ($matches->isNotEmpty() || $candidates->isEmpty())
            ? null
            : (int) $candidates->min(fn (Menu $m) => (float) $m->price);

        return [
            'matches' => $matches->map->toFrontend()->all(),
            'suggestedBudget' => $suggested,
        ];
    }
}
