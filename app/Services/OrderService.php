<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\Role;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Seluruh aturan bisnis pesanan ada di sini. Pelanggaran aturan => DomainException
 * (pesan aman ditampilkan ke pengguna).
 */
class OrderService
{
    /**
     * @param  array<int, array{id:int, qty:int}>  $items
     * @param  array{order_type:string, table_id:?int, payment_method:string, notes:?string}  $data
     */
    public function create(User $customer, array $items, array $data): Order
    {
        for ($attempt = 1; ; $attempt++) {
            try {
                return DB::transaction(fn () => $this->createInTransaction($customer, $items, $data));
            } catch (UniqueConstraintViolationException $e) {
                if ($attempt >= 3) {
                    throw new \DomainException('Sistem sedang sibuk, coba lagi.');
                }
            }
        }
    }

    private function createInTransaction(User $customer, array $items, array $data): Order
    {
        // Gabungkan id ganda & batasi jumlah
        $qtyById = [];
        foreach ($items as $i) {
            $qtyById[$i['id']] = min(20, ($qtyById[$i['id']] ?? 0) + $i['qty']);
        }
        if (! $qtyById) {
            throw new \DomainException('Keranjang kosong.');
        }

        // Harga & stok SELALU dari database, bukan dari klien
        $menus = Menu::whereIn('id', array_keys($qtyById))->lockForUpdate()->get()->keyBy('id');

        $total = 0;
        $lines = [];
        foreach ($qtyById as $id => $qty) {
            $menu = $menus->get($id);
            if (! $menu || ! $menu->is_available || $menu->stock < $qty) {
                throw new \DomainException('Ada menu yang tidak tersedia atau stoknya kurang. Perbarui keranjang Anda.');
            }
            $subtotal = (float) $menu->price * $qty;
            $total += $subtotal;
            $lines[] = ['menu_id' => $menu->id, 'menu_name' => $menu->name, 'quantity' => $qty, 'price' => $menu->price, 'subtotal' => $subtotal];
        }

        $tableId = null;
        if ($data['order_type'] === 'dine_in') {
            $table = RestaurantTable::lockForUpdate()->find($data['table_id'] ?? 0);
            if (! $table || $table->status !== 'available') {
                throw new \DomainException('Meja yang dipilih tidak tersedia.');
            }
            $table->update(['status' => 'occupied']);
            $tableId = $table->id;
        } elseif ($data['payment_method'] !== 'cash_on_counter') {
            throw new \DomainException('Pesanan takeaway dibayar di kasir.');
        }

        $order = new Order();
        $order->order_code = $this->nextCode();
        $order->user_id = $customer->id;
        $order->table_id = $tableId;
        $order->order_type = $data['order_type'];
        $order->total_price = $total;
        $order->status = OrderStatus::Pending;
        $order->payment_method = $data['payment_method'];
        $order->payment_status = 'unpaid';
        $order->notes = $data['notes'] ?? null;
        $order->save();

        foreach ($lines as $line) {
            $item = new \App\Models\OrderItem();
            $item->order_id = $order->id;
            foreach ($line as $k => $v) {
                $item->{$k} = $v;
            }
            $item->save();
        }

        $this->log($order, null, OrderStatus::Pending, $customer, 'Pesanan dibuat');

        return $order;
    }

    /** RR-YYYYMMDD-0001 (urutan harian). Unique constraint + retry menjaga dari tabrakan. */
    private function nextCode(): string
    {
        $prefix = 'RR-' . now()->format('Ymd') . '-';
        $last = Order::where('order_code', 'like', $prefix . '%')->lockForUpdate()->max('order_code');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    public function transition(Order $order, OrderStatus $to, User $actor, ?string $reason = null): Order
    {
        return DB::transaction(function () use ($order, $to, $actor, $reason) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $from = $order->status;

            if (! in_array($to, $actor->role->allowedTargets(), true)) {
                throw new \DomainException('Anda tidak berwenang melakukan tindakan ini.');
            }
            if ($actor->role === Role::Customer && ($order->user_id !== $actor->id || $from !== OrderStatus::Pending)) {
                throw new \DomainException('Pesanan hanya bisa dibatalkan saat masih menunggu konfirmasi.');
            }
            if (! $from->canTransitionTo($to)) {
                throw new \DomainException("Status tidak bisa diubah dari {$from->label()} ke {$to->label()}.");
            }

            $reason = $reason !== null ? trim($reason) : null;
            if ($to === OrderStatus::Cancelled && $actor->role !== Role::Customer && ! $reason) {
                throw new \DomainException('Alasan pembatalan wajib diisi.');
            }

            if ($to === OrderStatus::Confirmed) {
                $this->deductStock($order);
                $order->cashier_id = $actor->id;
            }

            if ($to === OrderStatus::Completed && $order->payment_status !== 'paid') {
                throw new \DomainException('Catat pembayaran terlebih dahulu sebelum menyelesaikan pesanan.');
            }

            if ($to === OrderStatus::Cancelled) {
                if ($from->holdsStock()) {
                    $this->restoreStock($order);
                }
                if ($order->payment_status === 'paid') {
                    $this->refund($order, $actor);
                }
                $order->cancellation_reason = $reason ?: 'Dibatalkan pelanggan';
            }

            if (in_array($to, [OrderStatus::Completed, OrderStatus::Cancelled], true)) {
                $this->releaseTable($order);
            }

            $order->status = $to;
            $order->save();
            $this->log($order, $from, $to, $actor, $reason);

            return $order;
        });
    }

    public function recordPayment(Order $order, User $cashier): Order
    {
        return DB::transaction(function () use ($order, $cashier) {
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($order->payment_status !== 'unpaid' || $order->status === OrderStatus::Cancelled) {
                throw new \DomainException('Pembayaran tidak dapat dicatat untuk pesanan ini.');
            }
            if ($order->status === OrderStatus::Pending) {
                throw new \DomainException('Konfirmasi pesanan terlebih dahulu.');
            }

            $p = new Payment();
            $p->order_id = $order->id;
            $p->amount = $order->total_price;
            $p->payment_method = $order->payment_method;
            $p->payment_status = 'paid';
            $p->processed_by = $cashier->id;
            $p->paid_at = now();
            $p->created_at = now();
            $p->save();

            $order->payment_status = 'paid';
            $order->save();

            return $order;
        });
    }

    private function deductStock(Order $order): void
    {
        $menus = Menu::withTrashed()->whereIn('id', $order->items->pluck('menu_id'))->lockForUpdate()->get()->keyBy('id');
        foreach ($order->items as $item) {
            $menu = $menus->get($item->menu_id);
            if (! $menu || $menu->stock < $item->quantity) {
                throw new \DomainException("Stok {$item->menu_name} tidak cukup. Batalkan pesanan atau hubungi manager.");
            }
        }
        foreach ($order->items as $item) {
            $menus[$item->menu_id]->decrement('stock', $item->quantity);
        }
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            Menu::withTrashed()->whereKey($item->menu_id)->increment('stock', $item->quantity);
        }
    }

    private function refund(Order $order, User $actor): void
    {
        $p = new Payment();
        $p->order_id = $order->id;
        $p->amount = $order->total_price;
        $p->payment_method = $order->payment_method;
        $p->payment_status = 'refunded';
        $p->processed_by = $actor->id;
        $p->paid_at = now();
        $p->created_at = now();
        $p->save();
        $order->payment_status = 'refunded';
    }

    private function releaseTable(Order $order): void
    {
        if ($order->table_id) {
            RestaurantTable::whereKey($order->table_id)->where('status', 'occupied')->update(['status' => 'available']);
        }
    }

    private function log(Order $order, ?OrderStatus $from, OrderStatus $to, User $by, ?string $notes): void
    {
        $h = new OrderStatusHistory();
        $h->order_id = $order->id;
        $h->changed_by = $by->id;
        $h->old_status = $from?->value;
        $h->new_status = $to->value;
        $h->notes = $notes;
        $h->created_at = now();
        $h->save();
    }
}
