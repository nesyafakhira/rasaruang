<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = Role::tryFrom((string) $request->query('role', ''));

        $users = User::query()
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%')->orWhere('email', 'like', '%' . addcslashes($q, '%_\\') . '%')))
            ->when($role, fn ($b) => $b->where('role', $role->value))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users.index', ['role' => 'admin', 'users' => $users, 'q' => $q, 'filter' => $role?->value, 'roles' => Role::cases()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['role' => 'admin', 'user' => new User(['is_active' => true]), 'roles' => Role::cases()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::enum(Role::class)],
            'password' => ['required', 'max:72', Password::min(8)->letters()->numbers()],
        ]);

        $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->role = Role::from($data['role']);
        $user->is_active = $request->boolean('is_active', true);
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Akun dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['role' => 'admin', 'user' => $user, 'roles' => Role::cases()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::enum(Role::class)],
            'password' => ['nullable', 'max:72', Password::min(8)->letters()->numbers()],
        ]);

        $self = $user->id === $request->user()->id;
        $active = $request->boolean('is_active');
        if ($self && (! $active || $data['role'] !== Role::Admin->value)) {
            return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan atau menurunkan role akun sendiri.');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = Role::from($data['role']);
        $user->is_active = $active;
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Akun diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        if ($user->orders()->exists()) {
            return back()->with('error', 'Akun punya riwayat pesanan. Nonaktifkan saja.');
        }
        $user->delete();

        return back()->with('success', 'Akun dihapus.');
    }
}
