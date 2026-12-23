@extends('layouts.dashboard')
@section('page_title', 'Pesanan ' . $order->order_code)
@section('content')
<a href="{{ route('kitchen.orders') }}" class="small">&larr; Antrean</a>
<div class="card border-0 shadow-sm mt-2" style="max-width: 36rem"><div class="card-body">
    <div class="d-flex justify-content-between mb-2"><strong>{{ $order->order_code }}</strong><x-status-badge :status="$order->status" /></div>
    <div class="small text-secondary mb-2">{{ $order->table ? 'Meja ' . $order->table->table_number : 'Takeaway' }}</div>
    <ul class="ps-3">@foreach ($order->items as $i)<li>{{ $i->quantity }} × {{ $i->menu_name }}</li>@endforeach</ul>
    @if ($order->notes)<p class="fst-italic">Catatan: {{ $order->notes }}</p>@endif
    @if ($order->status->value === 'confirmed')
        <form method="POST" action="{{ route('kitchen.orders.start', $order->id) }}">@csrf<button class="btn btn-primary">Mulai memasak</button></form>
    @elseif ($order->status->value === 'preparing')
        <form method="POST" action="{{ route('kitchen.orders.finish', $order->id) }}">@csrf<button class="btn btn-success">Tandai siap</button></form>
    @endif
</div></div>
@endsection
