<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(): View
    {
        return view('manager.tables', ['role' => 'manager', 'tables' => RestaurantTable::orderBy('table_number')->get()]);
    }

    public function store(Request $r): RedirectResponse
    {
        RestaurantTable::create($this->data($r));

        return back()->with('success', 'Meja ditambahkan.');
    }

    public function update(Request $r, RestaurantTable $table): RedirectResponse
    {
        $table->update($this->data($r, $table->id));

        return back()->with('success', 'Meja diperbarui.');
    }

    public function destroy(RestaurantTable $table): RedirectResponse
    {
        if (\App\Models\Order::where('table_id', $table->id)->whereNotIn('status', ['completed', 'cancelled'])->exists()) {
            return back()->with('error', 'Meja masih dipakai pesanan aktif.');
        }
        $table->delete();

        return back()->with('success', 'Meja dihapus.');
    }

    private function data(Request $r, ?int $ignore = null): array
    {
        return $r->validate([
            'table_number' => ['required', 'string', 'max:20', Rule::unique('restaurant_tables', 'table_number')->ignore($ignore)],
            'capacity' => ['required', 'integer', 'between:1,50'],
            'status' => ['required', Rule::in(['available', 'occupied', 'reserved'])],
        ]);
    }
}
