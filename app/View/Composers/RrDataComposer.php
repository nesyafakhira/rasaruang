<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\RestaurantTable;
use Illuminate\View\View;

/** Menyuntikkan data menu/meja (JSON) ke halaman yang dipakai JS katalog, keranjang, dan checkout. */
class RrDataComposer
{
    public function compose(View $view): void
    {
        if (! request()->is('/', 'menu', 'menu/*', 'rasamatch', 'cart', 'checkout')) {
            return;
        }

        $view->with('rrCategories', Category::orderBy('name')->pluck('name')->all());
        $view->with('rrMenus', Menu::with('category')->orderBy('id')->get()->map->toFrontend()->all());

        if (request()->is('checkout')) {
            $view->with('rrTables', RestaurantTable::where('status', 'available')
                ->orderBy('table_number')->get(['id', 'table_number', 'capacity', 'status'])->all());
        }
    }
}
