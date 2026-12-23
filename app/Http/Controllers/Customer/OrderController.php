<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('customer.orders', [
            'orders' => $request->user()->orders()->latest('id')->paginate(10),
        ]);
    }

    public function show(Request $request, int $id): View
    {
        return view('customer.order-detail', ['order' => $this->own($request, $id)]);
    }

    public function tracking(Request $request, int $id): View
    {
        return view('customer.order-tracking', ['order' => $this->own($request, $id)]);
    }

    public function success(Request $request, int $id): View
    {
        return view('customer.order-success', ['order' => $this->own($request, $id)]);
    }

    public function cancel(Request $request, int $id, OrderService $orders): RedirectResponse
    {
        $order = $this->own($request, $id);
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:200']]);

        try {
            $orders->transition($order, OrderStatus::Cancelled, $request->user(), $data['reason'] ?? null);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    /** Hanya pesanan milik pengguna login; selain itu 404 (anti-IDOR). */
    private function own(Request $request, int $id): Order
    {
        return $request->user()->orders()->with(['items', 'table', 'histories.changer'])->findOrFail($id);
    }
}
