@extends('layouts.app')

@section('title', 'Status Pesanan')

@section('content')
{{-- Hapus atribut data-demo saat backend terhubung (panel simulasi hilang) --}}
<div class="container rr-section" data-page="order-tracking" data-demo data-order-id="{{ $id }}">
    <div id="tr-not-found" class="alert alert-warning d-none" role="alert">
        Pesanan tidak ditemukan.
        <a href="{{ url('/orders') }}" class="alert-link">Lihat riwayat pesanan</a>.
    </div>

    <div id="tr-content" class="d-none">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1">Status Pesanan</h1>
                <p class="mb-0 text-secondary" data-f="code"></p>
            </div>
            <span class="badge fs-6" data-f="status"></span>
        </div>

        <p id="tr-notice" class="text-success" role="status"></p>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Perkembangan</h2>

                        <div id="tr-cancelled" class="alert alert-danger d-none" role="alert">
                            <strong>Pesanan dibatalkan.</strong>
                            <span id="tr-cancel-reason"></span>
                        </div>

                        <ol id="tr-timeline" class="rr-timeline"></ol>

                        <button id="tr-cancel" type="button" class="btn btn-outline-danger btn-sm mt-3 d-none">Batalkan Pesanan</button>

                        <div id="tr-demo" class="mt-3 pt-3 border-top d-none">
                            <small class="text-secondary d-block mb-2">Simulasi (hanya fase frontend)</small>
                            <button id="tr-advance" type="button" class="btn btn-outline-dark btn-sm">Majukan status</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Detail</h2>
                        <dl class="row mb-3">
                            <dt class="col-5">Jenis</dt><dd class="col-7" data-f="type"></dd>
                            <dt class="col-5">Lokasi</dt><dd class="col-7" data-f="table"></dd>
                            <dt class="col-5">Pembayaran</dt><dd class="col-7" data-f="method"></dd>
                            <dt class="col-5">Status bayar</dt><dd class="col-7" data-f="payment"></dd>
                            <dt class="col-5">Dibuat</dt><dd class="col-7" data-f="date"></dd>
                            <dt class="col-5">Catatan</dt><dd class="col-7" data-f="notes"></dd>
                        </dl>

                        <ul id="tr-items" class="list-unstyled mb-3"></ul>

                        <div class="d-flex justify-content-between">
                            <span>Total</span>
                            <strong class="fs-5" data-f="total"></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cancel-modal" tabindex="-1" aria-labelledby="cancel-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="cancel-title">Batalkan pesanan?</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Pesanan hanya bisa dibatalkan sebelum dikonfirmasi kasir.</p>
                    <label for="cancel-reason" class="form-label">Alasan (opsional)</label>
                    <textarea id="cancel-reason" class="form-control" rows="3" maxlength="200"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Kembali</button>
                    <button id="cancel-confirm" type="button" class="btn btn-danger">Ya, batalkan</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
