<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // tidak perlu `npm run build` untuk menjalankan test
    }

    private function user(Role $role, bool $active = true): User
    {
        $u = new User(['name' => 'T ' . $role->value, 'email' => $role->value . '@t.test', 'password' => 'Secret123']);
        $u->role = $role;
        $u->is_active = $active;
        $u->save();

        return $u;
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        foreach (['/checkout', '/orders', '/profile', '/admin', '/manager', '/cashier', '/kitchen'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_customer_cannot_open_staff_dashboards(): void
    {
        $c = $this->user(Role::Customer);
        foreach (['/admin', '/manager', '/cashier', '/kitchen', '/admin/users'] as $url) {
            $this->actingAs($c)->get($url)->assertForbidden();
        }
    }

    public function test_kitchen_cannot_open_payments_and_cashier_cannot_open_admin(): void
    {
        $this->actingAs($this->user(Role::Kitchen))->get('/cashier/payments')->assertForbidden();
        $this->actingAs($this->user(Role::Cashier))->get('/admin')->assertForbidden();
    }

    public function test_each_role_reaches_own_dashboard(): void
    {
        $map = ['administrator' => '/admin', 'manager' => '/manager', 'cashier' => '/cashier', 'kitchen_staff' => '/kitchen'];
        foreach ($map as $role => $url) {
            $this->actingAs($this->user(Role::from($role)))->get($url)->assertOk();
        }
    }

    public function test_manager_can_open_reports(): void
    {
        $this->actingAs($this->user(Role::Manager))->get('/manager/reports')->assertOk();
    }

    public function test_register_always_creates_customer_even_if_role_is_posted(): void
    {
        $this->post('/register', [
            'name' => 'Budi', 'email' => 'budi@t.test', 'password' => 'Secret123', 'password_confirmation' => 'Secret123',
            'role' => 'administrator', 'is_active' => 1,
        ])->assertRedirect('/');

        $this->assertSame(Role::Customer, User::where('email', 'budi@t.test')->first()->role);
    }

    public function test_inactive_account_cannot_login(): void
    {
        $this->user(Role::Customer, false);
        $this->post('/login', ['email' => 'customer@t.test', 'password' => 'Secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'x@t.test', 'password' => 'salah']);
        }
        $this->post('/login', ['email' => 'x@t.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak', session('errors')->first('email'));
    }
}
