@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container rr-section" data-page="order-detail" data-order-id="{{ $id }}">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/orders') }}">Pesanan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
    </nav>

    <div id="od-not-found" class="alert alert-warning d-none" role="alert">
        Pesanan tidak ditemukan.
        <a href="{{ url('/orders') }}" class="alert-link">Kembali ke riwayat</a>.
    </div>

    <div id="od-content" class="d-none">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h3 mb-0" data-f="code"></h1>
            <span class="badge fs-6" data-f="status"></span>
        </div>

        <div id="od-cancelled" class="alert alert-danger d-none" role="alert">
            <strong>Pesanan dibatalkan.</strong> <span id="od-cancel-reason"></span>
        </div>

        <div class="card border-0 shadow">
            <div class="card-body">
                <dl class="row mb-3">
                    <dt class="col-5 col-md-3">Tanggal</dt><dd class="col-7 col-md-9" data-f="date"></dd>
                    <dt class="col-5 col-md-3">Jenis</dt><dd class="col-7 col-md-9" data-f="type"></dd>
                    <dt class="col-5 col-md-3">Lokasi</dt><dd class="col-7 col-md-9" data-f="table"></dd>
                    <dt class="col-5 col-md-3">Pembayaran</dt><dd class="col-7 col-md-9" data-f="method"></dd>
                    <dt class="col-5 col-md-3">Status bayar</dt><dd class="col-7 col-md-9" data-f="payment"></dd>
                    <dt class="col-5 col-md-3">Catatan</dt><dd class="col-7 col-md-9" data-f="notes"></dd>
                </dl>

                <h2 class="h6">Item pesanan</h2>
                <ul id="od-items" class="list-unstyled mb-3"></ul>

                <div class="d-flex justify-content-between mb-4">
                    <span>Total</span>
                    <strong class="fs-5" data-f="total"></strong>
                </div>

                <a id="od-tracking" class="btn btn-primary">Lihat Status</a>
                <a href="{{ url('/orders') }}" class="btn btn-outline-dark">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
