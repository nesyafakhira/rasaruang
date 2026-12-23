<?php

namespace App\Http\Controllers\Staff;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderMonitorController extends Controller
{
    public function index(Request $r): View
    {
        $status = OrderStatus::tryFrom((string) $r->query('status', ''));
        $date = $this->date($r->query('date'));

        $orders = Order::with(['user', 'table'])
            ->when($status, fn ($q) => $q->where('status', $status->value))
            ->when($date, fn ($q) => $q->whereDate('created_at', $date))
            ->latest('id')->paginate(15)->withQueryString();

        return view('staff.orders', ['role' => $r->segment(1), 'area' => $r->segment(1), 'orders' => $orders, 'status' => $status?->value, 'date' => $date, 'statuses' => OrderStatus::cases()]);
    }

    public function show(Request $r, int $id): View
    {
        return view('staff.order-show', [
            'role' => $r->segment(1), 'area' => $r->segment(1),
            'order' => Order::with(['user', 'cashier', 'table', 'items', 'histories.changer'])->findOrFail($id),
        ]);
    }

    /** Koreksi oleh Manager: wajib alasan, tercatat di riwayat status. */
    public function cancel(Request $r, int $id, OrderService $s): RedirectResponse
    {
        $data = $r->validate(['reason' => ['required', 'string', 'min:3', 'max:200']]);

        try {
            $s->transition(Order::findOrFail($id), OrderStatus::Cancelled, $r->user(), '[Koreksi manager] ' . $data['reason']);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    private function date(mixed $v): ?string
    {
        return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : null;
    }
}
