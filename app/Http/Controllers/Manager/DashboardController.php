<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = fn () => Order::whereDate('created_at', today());

        return view('manager.dashboard', [
            'role' => 'manager',
            'stats' => [
                'Pesanan hari ini' => $today()->count(),
                'Penjualan hari ini' => \App\Support\Format::rupiah($today()->where('payment_status', 'paid')->sum('total_price')),
                'Pending' => Order::where('status', 'pending')->count(),
                'Diproses' => Order::whereIn('status', ['confirmed', 'preparing', 'ready'])->count(),
                'Selesai hari ini' => $today()->where('status', 'completed')->count(),
            ],
            'top' => OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.status', '!=', 'cancelled')
                ->selectRaw('order_items.menu_name, SUM(order_items.quantity) as qty')
                ->groupBy('order_items.menu_name')->orderByDesc('qty')->limit(5)->get(),
        ]);
    }
}
