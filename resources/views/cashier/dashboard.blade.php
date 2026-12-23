@extends('layouts.dashboard')
@section('page_title', 'Dashboard Kasir')
@section('content')
<div data-live data-interval="5000">
    <div class="row g-3">
        <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Pesanan baru" :value="$stats['pending']" /></div>
        <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Sedang diproses" :value="$stats['process']" /></div>
        <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Siap diserahkan" :value="$stats['ready']" /></div>
        <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Penjualan hari ini" :value="\App\Support\Format::rupiah($stats['sales'])" /></div>
    </div>
</div>
@endsection
