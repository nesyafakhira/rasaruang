@extends('layouts.app')

@section('title', 'Status Pesanan')

@section('content')
@php
    $flow = ['pending', 'confirmed', 'preparing', 'ready', 'completed'];
    $cancelled = $order->status === \App\Enums\OrderStatus::Cancelled;
    $idx = array_search($order->status->value, $flow, true);
@endphp
<div class="container rr-section">
    <a href="{{ route('orders.index') }}" class="small">&larr; Riwayat pesanan</a>
    @include('partials.flash')

    {{-- Wilayah ini diperbarui otomatis tiap 5 detik (polling) tanpa reload penuh --}}
    <div data-live data-interval="5000">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-3">
            <div>
                <h1 class="h3 mb-1">Status Pesanan</h1>
                <p class="mb-0 text-secondary">{{ $order->order_code }}</p>
            </div>
            <span class="fs-6"><x-status-badge :status="$order->status" /></span>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow"><div class="card-body">
                    <h2 class="h5 mb-3">Perkembangan</h2>
                    @if ($cancelled)
                        <div class="alert alert-danger" role="alert"><strong>Pesanan dibatalkan.</strong> {{ $order->cancellation_reason }}</div>
                    @else
                        <ol class="rr-timeline">
                            @foreach ($flow as $i => $s)
                                @php $st = \App\Enums\OrderStatus::from($s); @endphp
                                <li class="{{ $i < $idx ? 'is-done' : ($i === $idx ? 'is-current' : 'is-upcoming') }}">
                                    <span class="rr-dot"></span>
                                    <div class="fw-semibold">{{ $st->label() }}</div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                    @include('partials.customer-cancel')
                </div></div>
            </div>
            <div class="col-lg-7">
                <div class="card border-0 shadow"><div class="card-body">
                    <h2 class="h5 mb-3">Detail</h2>
                    @include('partials.order-summary')
                </div></div>
            </div>
        </div>
    </div>
</div>
@endsection
