@extends('layouts.dashboard')
@section('page_title', 'Pesanan ' . $order->order_code)
@section('content')
@php $st = $order->status; $final = in_array($st->value, ['completed', 'cancelled'], true); @endphp
<a href="{{ route('cashier.orders') }}" class="small">&larr; Incoming orders</a>
<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="d-flex justify-content-between mb-3"><h2 class="h5 mb-0">{{ $order->order_code }}</h2><x-status-badge :status="$st" /></div>
            @include('partials.order-summary', ['showCustomer' => true])
            @include('partials.history')
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h5 mb-3">Tindakan</h2>
            @if ($final)
                <p class="text-secondary mb-0">Pesanan sudah {{ strtolower($st->label()) }}.</p>
            @else
                @if ($st->value === 'pending')
                    <form method="POST" action="{{ route('cashier.orders.confirm', $order->id) }}" class="mb-3">@csrf
                        <button class="btn btn-primary w-100">Konfirmasi &amp; teruskan ke dapur</button>
                    </form>
                @endif
                @if ($order->payment_status === 'unpaid' && $st->value !== 'pending')
                    <form method="POST" action="{{ route('cashier.orders.pay', $order->id) }}" class="mb-3"
                          data-confirm="Catat pembayaran tunai {{ \App\Support\Format::rupiah($order->total_price) }}?" data-variant="success" data-confirm-text="Ya, sudah dibayar">@csrf
                        <button class="btn btn-success w-100">Catat pembayaran tunai</button>
                    </form>
                @endif
                @if ($st->value === 'ready')
                    <form method="POST" action="{{ route('cashier.orders.complete', $order->id) }}" class="mb-3">@csrf
                        <button class="btn btn-dark w-100">Tandai selesai (sudah diserahkan)</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('cashier.orders.cancel', $order->id) }}" data-confirm="Batalkan pesanan ini?">@csrf
                    <label for="reason" class="form-label small">Alasan pembatalan (wajib)</label>
                    <textarea id="reason" name="reason" class="form-control mb-2" rows="2" maxlength="200" required></textarea>
                    <button class="btn btn-outline-danger btn-sm">Batalkan pesanan</button>
                </form>
            @endif
        </div></div>
    </div>
</div>
@endsection
