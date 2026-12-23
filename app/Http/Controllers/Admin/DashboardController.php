<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use App\Support\Format;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'role' => 'admin',
            'stats' => [
                'Total akun' => User::count(),
                'Customer' => User::where('role', Role::Customer->value)->count(),
                'Pegawai' => User::where('role', '!=', Role::Customer->value)->count(),
                'Jumlah pesanan' => Order::count(),
                'Total penjualan' => Format::rupiah(Order::where('payment_status', 'paid')->sum('total_price')),
            ],
            'activities' => OrderStatusHistory::with(['order', 'changer'])->latest('id')->limit(10)->get(),
        ]);
    }
}
