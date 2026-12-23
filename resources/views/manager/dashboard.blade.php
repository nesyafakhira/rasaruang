@extends('layouts.dashboard')
@section('page_title', 'Dashboard Manager')
@section('content')
<div data-live data-interval="10000">
    <div class="row g-3 mb-4">
        @foreach ($stats as $label => $value)
            <div class="col-6 col-lg"><x-dashboard.stat-card :label="$label" :value="$value" /></div>
        @endforeach
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h6 mb-3">Menu terlaris</h2>
        <ol class="mb-0">@forelse ($top as $t)<li>{{ $t->menu_name }} — {{ $t->qty }} porsi</li>@empty<li class="text-secondary list-unstyled">Belum ada data.</li>@endforelse</ol>
    </div></div>
</div>
@endsection
