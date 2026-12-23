<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function store(Request $request, OrderService $orders): RedirectResponse
    {
        $data = $request->validate([
            'order_type' => ['required', Rule::in(['dine_in', 'takeaway'])],
            'table_id' => ['required_if:order_type,dine_in', 'nullable', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in(['cash_on_counter', 'cash_at_table'])],
            'notes' => ['nullable', 'string', 'max:200'],
            'items' => ['required', 'json', 'max:4000'],
        ]);

        $items = json_decode($data['items'], true);
        Validator::make(['items' => $items], [
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.id' => ['required', 'integer', 'min:1'],
            'items.*.qty' => ['required', 'integer', 'between:1,20'],
        ])->validate();

        $items = array_map(fn ($i) => ['id' => (int) $i['id'], 'qty' => (int) $i['qty']], $items);

        try {
            $order = $orders->create($request->user(), $items, [
                'order_type' => $data['order_type'],
                'table_id' => $data['order_type'] === 'dine_in' ? (int) $data['table_id'] : null,
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.success', $order->id);
    }
}
