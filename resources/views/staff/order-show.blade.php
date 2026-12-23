@extends('layouts.dashboard')
@section('page_title', 'Pesanan ' . $order->order_code)
@section('content')
<a href="{{ route($area . '.orders.index') }}" class="small">&larr; Daftar pesanan</a>
<div class="row g-4 mt-1">
    <div class="col-lg-7"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="d-flex justify-content-between mb-3"><h2 class="h5 mb-0">{{ $order->order_code }}</h2><x-status-badge :status="$order->status" /></div>
        @include('partials.order-summary', ['showCustomer' => true])
        @include('partials.history')
    </div></div></div>
    @if ($area === 'manager' && ! in_array($order->status->value, ['completed', 'cancelled'], true))
        <div class="col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h5">Koreksi pesanan</h2>
            <form method="POST" action="{{ route('manager.orders.cancel', $order->id) }}" data-confirm="Batalkan pesanan ini sebagai koreksi? Tindakan dicatat di riwayat.">
                @csrf
                <label for="reason" class="form-label small">Alasan (wajib, tercatat)</label>
                <textarea id="reason" name="reason" class="form-control mb-2" rows="2" maxlength="200" required></textarea>
                <button class="btn btn-outline-danger btn-sm">Batalkan pesanan</button>
            </form>
        </div></div></div>
    @endif
</div>
@endsection
