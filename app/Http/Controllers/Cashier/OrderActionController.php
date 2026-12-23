<?php

namespace App\Http\Controllers\Cashier;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderActionController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    public function confirm(Request $r, int $id): RedirectResponse
    {
        return $this->run(fn () => $this->orders->transition(Order::findOrFail($id), OrderStatus::Confirmed, $r->user()), 'Pesanan dikonfirmasi dan diteruskan ke dapur.');
    }

    public function complete(Request $r, int $id): RedirectResponse
    {
        return $this->run(fn () => $this->orders->transition(Order::findOrFail($id), OrderStatus::Completed, $r->user()), 'Pesanan selesai.');
    }

    public function cancel(Request $r, int $id): RedirectResponse
    {
        $data = $r->validate(['reason' => ['required', 'string', 'min:3', 'max:200']]);

        return $this->run(fn () => $this->orders->transition(Order::findOrFail($id), OrderStatus::Cancelled, $r->user(), $data['reason']), 'Pesanan dibatalkan.');
    }

    public function pay(Request $r, int $id): RedirectResponse
    {
        return $this->run(fn () => $this->orders->recordPayment(Order::findOrFail($id), $r->user()), 'Pembayaran dicatat.');
    }

    private function run(\Closure $fn, string $ok): RedirectResponse
    {
        try {
            $fn();
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $ok);
    }
}
