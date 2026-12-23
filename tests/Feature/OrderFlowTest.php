<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // tidak perlu `npm run build` untuk menjalankan test
    }

    private function user(Role $role, string $email): User
    {
        $u = new User(['name' => $email, 'email' => $email, 'password' => 'Secret123']);
        $u->role = $role;
        $u->is_active = true;
        $u->save();

        return $u;
    }

    private function menu(int $price = 20000, int $stock = 5): Menu
    {
        $cat = Category::firstOrCreate(['name' => 'Main']);

        return Menu::create(['category_id' => $cat->id, 'name' => 'Nasi ' . uniqid(), 'price' => $price, 'stock' => $stock, 'spice_level' => 'none', 'is_available' => true]);
    }

    private function place(User $customer, Menu $menu, int $qty = 2, string $type = 'takeaway', ?int $table = null): Order
    {
        return app(OrderService::class)->create($customer, [['id' => $menu->id, 'qty' => $qty]], [
            'order_type' => $type, 'table_id' => $table, 'payment_method' => 'cash_on_counter', 'notes' => null,
        ]);
    }

    public function test_total_is_computed_from_database_prices_and_code_format(): void
    {
        $c = $this->user(Role::Customer, 'c@t.test');
        $order = $this->place($c, $this->menu(20000), 3);

        $this->assertEquals(60000, $order->total_price);
        $this->assertMatchesRegularExpression('/^RR-\d{8}-0001$/', $order->order_code);
        $this->assertSame(OrderStatus::Pending, $order->status);
    }

    public function test_order_codes_are_unique_and_sequential(): void
    {
        $c = $this->user(Role::Customer, 'c@t.test');
        $m = $this->menu();
        $a = $this->place($c, $m, 1);
        $b = $this->place($c, $m, 1);
        $this->assertNotSame($a->order_code, $b->order_code);
        $this->assertStringEndsWith('0002', $b->order_code);
    }

    public function test_cannot_order_more_than_stock(): void
    {
        $this->expectException(\DomainException::class);
        $this->place($this->user(Role::Customer, 'c@t.test'), $this->menu(10000, 1), 2);
    }

    public function test_dine_in_requires_available_table_and_marks_it_occupied(): void
    {
        $c = $this->user(Role::Customer, 'c@t.test');
        $t = RestaurantTable::create(['table_number' => 'A1', 'capacity' => 2, 'status' => 'available']);
        $this->place($c, $this->menu(), 1, 'dine_in', $t->id);
        $this->assertSame('occupied', $t->fresh()->status);

        $this->expectException(\DomainException::class);
        $this->place($c, $this->menu(), 1, 'dine_in', $t->id);
    }

    public function test_stock_is_deducted_on_confirm_and_restored_on_cancel(): void
    {
        $svc = app(OrderService::class);
        $c = $this->user(Role::Customer, 'c@t.test');
        $k = $this->user(Role::Cashier, 'k@t.test');
        $m = $this->menu(10000, 5);
        $order = $this->place($c, $m, 2);

        $this->assertSame(5, $m->fresh()->stock);               // belum dipotong saat Pending
        $svc->transition($order, OrderStatus::Confirmed, $k);
        $this->assertSame(3, $m->fresh()->stock);
        $svc->transition($order, OrderStatus::Cancelled, $k, 'Pelanggan batal');
        $this->assertSame(5, $m->fresh()->stock);               // dikembalikan
    }

    public function test_full_happy_path_and_cannot_complete_unpaid(): void
    {
        $svc = app(OrderService::class);
        $c = $this->user(Role::Customer, 'c@t.test');
        $k = $this->user(Role::Cashier, 'k@t.test');
        $d = $this->user(Role::Kitchen, 'd@t.test');
        $order = $this->place($c, $this->menu(), 1);

        $svc->transition($order, OrderStatus::Confirmed, $k);
        $svc->transition($order, OrderStatus::Preparing, $d);
        $svc->transition($order, OrderStatus::Ready, $d);

        try {
            $svc->transition($order, OrderStatus::Completed, $k);
            $this->fail('Seharusnya ditolak: belum dibayar');
        } catch (\DomainException) {
        }

        $svc->recordPayment($order, $k);
        $svc->transition($order, OrderStatus::Completed, $k);

        $order->refresh();
        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertSame('paid', $order->payment_status);
        $this->assertCount(5, $order->histories);
    }

    public function test_roles_cannot_make_forbidden_transitions(): void
    {
        $svc = app(OrderService::class);
        $c = $this->user(Role::Customer, 'c@t.test');
        $d = $this->user(Role::Kitchen, 'd@t.test');
        $order = $this->place($c, $this->menu(), 1);

        $this->expectException(\DomainException::class);
        $svc->transition($order, OrderStatus::Confirmed, $d); // dapur tidak boleh konfirmasi
    }

    public function test_customer_cannot_view_or_cancel_someone_elses_order(): void
    {
        $owner = $this->user(Role::Customer, 'o@t.test');
        $other = $this->user(Role::Customer, 'x@t.test');
        $order = $this->place($owner, $this->menu(), 1);

        $this->actingAs($other)->get("/orders/{$order->id}")->assertNotFound();
        $this->actingAs($other)->post("/orders/{$order->id}/cancel")->assertNotFound();
        $this->actingAs($owner)->get("/orders/{$order->id}")->assertOk();
    }

    public function test_customer_cancel_only_when_pending(): void
    {
        $svc = app(OrderService::class);
        $c = $this->user(Role::Customer, 'c@t.test');
        $k = $this->user(Role::Cashier, 'k@t.test');
        $order = $this->place($c, $this->menu(), 1);
        $svc->transition($order, OrderStatus::Confirmed, $k);

        $this->expectException(\DomainException::class);
        $svc->transition($order, OrderStatus::Cancelled, $c);
    }

    public function test_checkout_endpoint_ignores_client_prices(): void
    {
        $c = $this->user(Role::Customer, 'c@t.test');
        $m = $this->menu(15000, 10);

        $this->actingAs($c)->post('/checkout', [
            'order_type' => 'takeaway', 'payment_method' => 'cash_on_counter', 'notes' => 'x',
            'items' => json_encode([['id' => $m->id, 'qty' => 2, 'price' => 1]]),
            'total_price' => 1,
        ])->assertRedirect();

        $this->assertEquals(30000, Order::first()->total_price);
    }

    public function test_rasamatch_returns_matches_and_suggested_budget(): void
    {
        $this->menu(25000, 5);
        $this->postJson('/rasamatch/search', ['budget' => 30000])->assertOk()->assertJsonCount(1, 'matches');
        $this->postJson('/rasamatch/search', ['budget' => 5000])->assertOk()->assertJsonPath('suggestedBudget', 25000);
        $this->postJson('/rasamatch/search', ['budget' => 10])->assertStatus(422);
    }
}
