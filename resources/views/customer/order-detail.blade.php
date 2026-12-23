@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container rr-section">
    <a href="{{ route('orders.index') }}" class="small">&larr; Riwayat pesanan</a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-3">
        <h1 class="h3 mb-0">{{ $order->order_code }}</h1>
        <x-status-badge :status="$order->status" />
    </div>
    @include('partials.flash')

    <div class="card border-0 shadow mb-3"><div class="card-body">
        @include('partials.order-summary')
    </div></div>

    @if ($order->status === \App\Enums\OrderStatus::Cancelled)
        <div class="alert alert-danger">Dibatalkan: {{ $order->cancellation_reason }}</div>
    @endif

    <a href="{{ route('orders.tracking', $order->id) }}" class="btn btn-primary">Lacak Pesanan</a>
    @include('partials.customer-cancel')
</div>
@endsection
