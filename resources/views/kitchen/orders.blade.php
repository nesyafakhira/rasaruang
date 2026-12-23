@extends('layouts.dashboard')
@section('page_title', 'Antrean Dapur')
@section('content')
<div data-live data-interval="5000">
    <div class="row g-3">
        @forelse ($orders as $o)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <strong>{{ $o->order_code }}</strong><x-status-badge :status="$o->status" />
                    </div>
                    <div class="small text-secondary mb-2">{{ $o->table ? 'Meja ' . $o->table->table_number : 'Takeaway' }} · masuk {{ $o->updated_at->format('H:i') }}</div>
                    <ul class="mb-2 ps-3">
                        @foreach ($o->items as $i)<li>{{ $i->quantity }} × {{ $i->menu_name }}</li>@endforeach
                    </ul>
                    @if ($o->notes)<p class="small fst-italic">Catatan: {{ $o->notes }}</p>@endif
                    @if ($o->status->value === 'confirmed')
                        <form method="POST" action="{{ route('kitchen.orders.start', $o->id) }}">@csrf<button class="btn btn-primary btn-sm">Mulai memasak</button></form>
                    @else
                        <form method="POST" action="{{ route('kitchen.orders.finish', $o->id) }}">@csrf<button class="btn btn-success btn-sm">Tandai siap</button></form>
                    @endif
                </div></div>
            </div>
        @empty
            <p class="text-secondary">Tidak ada antrean.</p>
        @endforelse
    </div>
</div>
@endsection
