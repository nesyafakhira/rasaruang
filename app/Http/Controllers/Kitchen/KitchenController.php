<?php

namespace App\Http\Controllers\Kitchen;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function dashboard(): View
    {
        return view('kitchen.dashboard', ['role' => 'kitchen', 'stats' => [
            'new' => Order::where('status', 'confirmed')->count(),
            'cooking' => Order::where('status', 'preparing')->count(),
            'ready' => Order::where('status', 'ready')->count(),
        ]]);
    }

    public function orders(): View
    {
        return view('kitchen.orders', [
            'role' => 'kitchen',
            'orders' => Order::with(['table', 'items'])->whereIn('status', ['confirmed', 'preparing'])->oldest('updated_at')->get(),
        ]);
    }

    public function show(int $id): View
    {
        return view('kitchen.show', ['role' => 'kitchen', 'order' => Order::with(['table', 'items'])->findOrFail($id)]);
    }

    public function history(): View
    {
        return view('kitchen.history', [
            'role' => 'kitchen',
            'orders' => Order::with(['table', 'histories'])->whereIn('status', ['ready', 'completed'])->latest('updated_at')->paginate(20),
        ]);
    }

    public function start(Request $r, int $id, OrderService $s): RedirectResponse
    {
        return $this->move($s, $r, $id, OrderStatus::Preparing, 'Mulai memasak.');
    }

    public function finish(Request $r, int $id, OrderService $s): RedirectResponse
    {
        return $this->move($s, $r, $id, OrderStatus::Ready, 'Pesanan siap diserahkan.');
    }

    private function move(OrderService $s, Request $r, int $id, OrderStatus $to, string $ok): RedirectResponse
    {
        try {
            $s->transition(Order::findOrFail($id), $to, $r->user());
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('kitchen.orders')->with('success', $ok);
    }
}
