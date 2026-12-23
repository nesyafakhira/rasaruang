<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'password']));
        $user->role = Role::Customer; // registrasi publik SELALU customer
        $user->is_active = true;
        $user->save();

        auth()->login($user);
        $request->session()->regenerate();

        return redirect('/');
    }
}
