@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container rr-section" data-page="order-history">
    <h1 class="h2 mb-4">Riwayat Pesanan</h1>

    <div class="row mb-3">
        <div class="col-md-4">
            <label for="oh-status" class="visually-hidden">Filter status</label>
            <select id="oh-status" class="form-select">
                <option value="">Semua status</option>
            </select>
        </div>
    </div>

    <div id="oh-empty" class="text-center py-5 d-none">
        <p id="oh-empty-text" class="text-secondary"></p>
        <a id="oh-empty-cta" href="{{ url('/menu') }}" class="btn btn-primary">Lihat Menu</a>
    </div>

    <div id="oh-list" aria-live="polite"></div>

    <nav id="oh-pager" class="d-flex justify-content-between align-items-center d-none" aria-label="Halaman riwayat">
        <button id="oh-prev" type="button" class="btn btn-outline-dark btn-sm">Sebelumnya</button>
        <span id="oh-page" class="small text-secondary"></span>
        <button id="oh-next" type="button" class="btn btn-outline-dark btn-sm">Berikutnya</button>
    </nav>

    <template id="order-row-tpl">
        <article class="card rr-card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <strong data-f="code"></strong>
                    <div class="small text-secondary" data-f="date"></div>
                </div>
                <span class="badge" data-f="status"></span>
                <strong data-f="total"></strong>
                <a class="btn btn-outline-dark btn-sm" data-detail>Detail</a>
            </div>
        </article>
    </template>
</div>
@endsection
