<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian: ->middleware('role:administrator') atau 'role:manager,administrator'.
 * Akun nonaktif dipaksa logout. Role tidak cocok => 403 (bukan redirect, agar tidak membocorkan struktur).
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
        }

        $allowed = array_filter(array_map(fn ($r) => Role::tryFrom($r), $roles));

        abort_unless($user->hasRole(...$allowed), 403);

        return $next($request);
    }
}
