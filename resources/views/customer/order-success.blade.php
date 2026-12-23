@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
@php use App\Support\Format; @endphp
<div class="container rr-section text-center" data-clear-cart>
    <div class="mx-auto" style="max-width: 32rem">
        <h1 class="h2 text-success mb-2">Pesanan berhasil dibuat!</h1>
        <p class="text-secondary">Simpan nomor pesanan Anda. Kasir akan segera mengonfirmasi.</p>

        <div class="card border-0 shadow mb-4"><div class="card-body">
            <div class="text-secondary small">Nomor pesanan</div>
            <div class="fs-3 fw-bold mb-3">{{ $order->order_code }}</div>
            <dl class="row text-start mb-0">
                <dt class="col-6">Jenis</dt><dd class="col-6">{{ Format::ORDER_TYPE[$order->order_type] }}</dd>
                <dt class="col-6">Lokasi</dt><dd class="col-6">{{ $order->table ? 'Meja ' . $order->table->table_number : 'Takeaway' }}</dd>
                <dt class="col-6">Total</dt><dd class="col-6 fw-bold">{{ Format::rupiah($order->total_price) }}</dd>
            </dl>
        </div></div>

        <a href="{{ route('orders.tracking', $order->id) }}" class="btn btn-primary me-2">Lihat Status</a>
        <a href="{{ route('menu.index') }}" class="btn btn-outline-dark">Kembali ke Menu</a>
    </div>
</div>
@endsection
