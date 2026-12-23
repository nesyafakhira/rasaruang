<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ReportService
{
    public function summary(Carbon $from, Carbon $to): array
    {
        $from = $from->copy()->startOfDay();
        $to = $to->copy()->endOfDay();
        $base = fn () => Order::whereBetween('created_at', [$from, $to]);

        // Penjualan hanya dari pesanan yang benar-benar dibayar (refunded tidak dihitung)
        $paid = fn () => $base()->where('payment_status', 'paid');

        $daily = $paid()->selectRaw('DATE(created_at) as d, SUM(total_price) as sales, COUNT(*) as cnt')
            ->groupBy('d')->orderBy('d')->get()->keyBy('d');

        $series = [];
        foreach (CarbonPeriod::create($from, $to) as $day) {
            $key = $day->format('Y-m-d');
            $series[] = ['label' => $day->format('d/m'), 'sales' => (float) ($daily[$key]->sales ?? 0)];
        }

        return [
            'orders' => $base()->count(),
            'completed' => $base()->where('status', 'completed')->count(),
            'cancelled' => $base()->where('status', 'cancelled')->count(),
            'sales' => (float) $paid()->sum('total_price'),
            'series' => $series,
            'max' => max(1, ...array_column($series, 'sales')),
            'top' => OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.status', '!=', 'cancelled')
                ->whereBetween('orders.created_at', [$from, $to])
                ->selectRaw('order_items.menu_name, SUM(order_items.quantity) as qty')
                ->groupBy('order_items.menu_name')->orderByDesc('qty')->limit(5)->get(),
            'byMethod' => $paid()->selectRaw('payment_method, SUM(total_price) as total, COUNT(*) as cnt')
                ->groupBy('payment_method')->get(),
        ];
    }
}
