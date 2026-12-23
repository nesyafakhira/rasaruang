@extends('layouts.dashboard')
@section('page_title', 'Dashboard Dapur')
@section('content')
<div data-live data-interval="5000">
    <div class="row g-3">
        <div class="col-md-4"><x-dashboard.stat-card label="Pesanan baru" :value="$stats['new']" /></div>
        <div class="col-md-4"><x-dashboard.stat-card label="Sedang diproses" :value="$stats['cooking']" /></div>
        <div class="col-md-4"><x-dashboard.stat-card label="Siap" :value="$stats['ready']" /></div>
    </div>
    <p class="mt-3"><a class="btn btn-primary" href="{{ route('kitchen.orders') }}">Lihat antrean ({{ $stats['new'] + $stats['cooking'] }})</a></p>
</div>
@endsection
