@extends('layouts.dashboard')

@section('page_title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach ($stats as $label => $value)
        <div class="col-6 col-lg"><x-dashboard.stat-card :label="$label" :value="$value" /></div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h6 mb-3">Aktivitas terbaru</h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Waktu</th><th>Pesanan</th><th>Status</th><th>Oleh</th></tr></thead>
                <tbody>
                @forelse ($activities as $a)
                    <tr>
                        <td>{{ $a->created_at?->format('d/m H:i') }}</td>
                        <td>{{ $a->order?->order_code }}</td>
                        <td><x-status-badge :status="$a->new_status" /></td>
                        <td>{{ $a->changer?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-secondary">Belum ada aktivitas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
