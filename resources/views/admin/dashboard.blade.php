@extends('layouts.dashboard')

@section('page_title', 'Dashboard')

@section('content')
<div data-page="admin-dashboard">
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg"><x-dashboard.stat-card label="Total akun" id="stat-users" /></div>
        <div class="col-6 col-lg"><x-dashboard.stat-card label="Customer" id="stat-customers" /></div>
        <div class="col-6 col-lg"><x-dashboard.stat-card label="Pegawai" id="stat-staff" /></div>
        <div class="col-6 col-lg"><x-dashboard.stat-card label="Jumlah pesanan" id="stat-orders" /></div>
        <div class="col-12 col-lg"><x-dashboard.stat-card label="Total penjualan (sudah dibayar)" id="stat-sales" /></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Penjualan 7 hari terakhir</h2>
                    <div id="sales-chart" class="rr-bars" role="group" aria-label="Grafik penjualan 7 hari terakhir"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Aktivitas terbaru</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr><th scope="col">Waktu</th><th scope="col">Pesanan</th><th scope="col">Status</th><th scope="col">Oleh</th></tr>
                            </thead>
                            <tbody id="activity-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button id="reset-demo" type="button" class="btn btn-outline-danger btn-sm">Reset data demo</button>
    </div>
</div>
@endsection
