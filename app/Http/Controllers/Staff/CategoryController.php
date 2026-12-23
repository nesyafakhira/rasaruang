<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Dipakai Admin dan Manager (area = segmen URL pertama; grup rute sudah dibatasi middleware role). */
class CategoryController extends Controller
{
    public function index(Request $r): View
    {
        return view('staff.categories', ['role' => $r->segment(1), 'area' => $r->segment(1), 'categories' => Category::withCount('menus')->orderBy('name')->get()]);
    }

    public function store(Request $r): RedirectResponse
    {
        Category::create($this->data($r));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $r, Category $category): RedirectResponse
    {
        $category->update($this->data($r, $category->id));

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->menus()->withTrashed()->exists()) {
            return back()->with('error', 'Kategori masih dipakai menu.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function data(Request $r, ?int $ignore = null): array
    {
        return $r->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($ignore)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
