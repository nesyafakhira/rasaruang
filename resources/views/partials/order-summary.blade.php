@php use App\Support\Format; @endphp
<dl class="row mb-3">
    <dt class="col-5">Jenis</dt><dd class="col-7">{{ Format::ORDER_TYPE[$order->order_type] ?? '-' }}</dd>
    <dt class="col-5">Lokasi</dt><dd class="col-7">{{ $order->table ? 'Meja ' . $order->table->table_number : 'Takeaway' }}</dd>
    <dt class="col-5">Pembayaran</dt><dd class="col-7">{{ Format::PAYMENT_METHOD[$order->payment_method] ?? '-' }}</dd>
    <dt class="col-5">Status bayar</dt><dd class="col-7">{{ Format::PAYMENT_STATUS[$order->payment_status] ?? '-' }}</dd>
    @isset($showCustomer)
        <dt class="col-5">Customer</dt><dd class="col-7">{{ $order->user?->name }}</dd>
        <dt class="col-5">Kasir</dt><dd class="col-7">{{ $order->cashier?->name ?? '-' }}</dd>
    @endisset
    <dt class="col-5">Dibuat</dt><dd class="col-7">{{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</dd>
    <dt class="col-5">Catatan</dt><dd class="col-7">{{ $order->notes ?: '-' }}</dd>
</dl>

<ul class="list-unstyled mb-3">
    @foreach ($order->items as $item)
        <li class="d-flex justify-content-between gap-2 mb-1">
            <span>{{ $item->quantity }} × {{ $item->menu_name }}</span>
            <span>{{ Format::rupiah($item->subtotal) }}</span>
        </li>
    @endforeach
</ul>
<div class="d-flex justify-content-between">
    <span>Total</span><strong class="fs-5">{{ Format::rupiah($order->total_price) }}</strong>
</div>
