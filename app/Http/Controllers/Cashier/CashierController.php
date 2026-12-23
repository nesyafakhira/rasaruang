<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\View\View;

class CashierController extends Controller
{
    private const WITH = ['user', 'table'];

    public function dashboard(): View
    {
        return view('cashier.dashboard', ['role' => 'cashier', 'stats' => [
            'pending' => Order::where('status', 'pending')->count(),
            'process' => Order::whereIn('status', ['confirmed', 'preparing'])->count(),
            'ready' => Order::where('status', 'ready')->count(),
            'sales' => Order::where('payment_status', 'paid')->whereDate('created_at', today())->sum('total_price'),
        ]]);
    }

    public function incoming(): View
    {
        return view('cashier.orders', [
            'role' => 'cashier', 'title' => 'Incoming Orders',
            'orders' => Order::with(self::WITH)->where('status', 'pending')->oldest()->get(),
        ]);
    }

    public function ready(): View
    {
        return view('cashier.orders', [
            'role' => 'cashier', 'title' => 'Ready Orders',
            'orders' => Order::with(self::WITH)->where('status', 'ready')->oldest('updated_at')->get(),
        ]);
    }

    public function show(int $id): View
    {
        return view('cashier.show', [
            'role' => 'cashier',
            'order' => Order::with(['user', 'table', 'items.menu', 'cashier', 'histories.changer'])->findOrFail($id),
        ]);
    }

    public function payments(): View
    {
        return view('cashier.orders', [
            'role' => 'cashier', 'title' => 'Payments (belum dibayar)',
            'orders' => Order::with(self::WITH)->where('payment_status', 'unpaid')
                ->whereIn('status', ['confirmed', 'preparing', 'ready'])->oldest()->get(),
        ]);
    }

    public function transactions(): View
    {
        return view('cashier.transactions', [
            'role' => 'cashier',
            'payments' => Payment::with(['order', 'processor'])->latest('id')->paginate(20),
        ]);
    }
}
