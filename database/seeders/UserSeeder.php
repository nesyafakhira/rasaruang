<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo: jangan dipakai di production. Password dari .env (SEED_PASSWORD), bukan di-hardcode di repo.
        $password = env('SEED_PASSWORD');
        if (app()->isProduction() || ! $password) {
            $this->command?->warn('UserSeeder dilewati: set SEED_PASSWORD di .env (hanya untuk lokal/demo).');
            return;
        }

        $accounts = [
            ['Admin RasaRuang',   'admin@rasaruang.test',   Role::Admin],
            ['Manager RasaRuang', 'manager@rasaruang.test', Role::Manager],
            ['Kasir RasaRuang',   'kasir@rasaruang.test',   Role::Cashier],
            ['Dapur RasaRuang',   'dapur@rasaruang.test',   Role::Kitchen],
            ['Customer Demo',     'customer@rasaruang.test', Role::Customer],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->password = $password; // di-hash otomatis oleh cast 'hashed'
            $user->role = $role;
            $user->is_active = true;
            $user->email_verified_at = now();
            $user->save();
        }
    }
}
