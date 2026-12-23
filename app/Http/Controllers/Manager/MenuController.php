<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $cat = $request->integer('category') ?: null;

        $menus = Menu::with('category')
            ->when($q !== '', fn ($b) => $b->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%'))
            ->when($cat, fn ($b) => $b->where('category_id', $cat))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('manager.menus.index', ['role' => 'manager', 'menus' => $menus, 'categories' => Category::orderBy('name')->get(), 'q' => $q, 'cat' => $cat]);
    }

    public function create(): View
    {
        return view('manager.menus.form', ['role' => 'manager', 'menu' => new Menu(['is_available' => true, 'spice_level' => 'none']), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $menu = new Menu();
        $this->fill($menu, $request);

        return redirect()->route('manager.menus.index')->with('success', 'Menu ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('manager.menus.form', ['role' => 'manager', 'menu' => $menu, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $this->fill($menu, $request);

        return redirect()->route('manager.menus.index')->with('success', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete(); // soft delete: riwayat transaksi tetap utuh

        return back()->with('success', 'Menu dihapus.');
    }

    private function fill(Menu $menu, Request $request): void
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'spice_level' => ['required', Rule::in(['none', 'mild', 'medium', 'hot'])],
            'is_available' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $menu->fill($data)->save();
    }

    /** Nama file dibuat server (bukan dari klien) dan ekstensi dari MIME hasil deteksi. */
    private function storeImage(UploadedFile $file): string
    {
        $name = Str::uuid() . '.' . $file->guessExtension();
        $file->move(public_path('assets/img/menu'), $name);

        return $name;
    }
}
