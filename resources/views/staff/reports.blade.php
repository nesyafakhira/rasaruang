@extends('layouts.dashboard')
@section('page_title', 'Laporan')
@section('content')
@php use App\Support\Format; @endphp
<form method="GET" class="d-flex flex-wrap gap-2 mb-3 align-items-end">
    <div><label class="form-label small mb-0" for="from">Dari</label><input id="from" type="date" name="from" value="{{ $from }}" class="form-control"></div>
    <div><label class="form-label small mb-0" for="to">Sampai</label><input id="to" type="date" name="to" value="{{ $to }}" class="form-control"></div>
    <button class="btn btn-outline-dark">Terapkan</button>
</form>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Total transaksi" :value="$data['orders']" /></div>
    <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Total penjualan (dibayar)" :value="Format::rupiah($data['sales'])" /></div>
    <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Pesanan selesai" :value="$data['completed']" /></div>
    <div class="col-6 col-lg-3"><x-dashboard.stat-card label="Pesanan dibatalkan" :value="$data['cancelled']" /></div>
</div>
<div class="row g-4">
    <div class="col-lg-7"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <h2 class="h6 mb-3">Grafik penjualan</h2>
        <div class="rr-bars" role="img" aria-label="Grafik penjualan harian">
            @foreach ($data['series'] as $d)
                <div class="rr-bar-col">
                    <div class="rr-bar-track"><div class="rr-bar" style="height: {{ round($d['sales'] / $data['max'] * 100) }}%" title="{{ $d['label'] }}: {{ Format::rupiah($d['sales']) }}"></div></div>
                    <small class="text-secondary">{{ $d['label'] }}</small>
                </div>
            @endforeach
        </div>
    </div></div></div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <h2 class="h6 mb-2">Menu terlaris</h2>
            <ol class="mb-0">@forelse ($data['top'] as $t)<li>{{ $t->menu_name }} — {{ $t->qty }}</li>@empty<li class="list-unstyled text-secondary">Belum ada data.</li>@endforelse</ol>
        </div></div>
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h6 mb-2">Rekap pembayaran</h2>
            @forelse ($data['byMethod'] as $m)
                <div class="d-flex justify-content-between"><span>{{ Format::PAYMENT_METHOD[$m->payment_method] ?? $m->payment_method }} ({{ $m->cnt }})</span><strong>{{ Format::rupiah($m->total) }}</strong></div>
            @empty<span class="text-secondary">Belum ada pembayaran.</span>@endforelse
        </div></div>
    </div>
</div>
@endsection
