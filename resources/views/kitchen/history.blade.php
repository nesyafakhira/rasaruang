@extends('layouts.dashboard')
@section('page_title', 'Riwayat Dapur')
@section('content')
<div class="table-responsive">
    <table class="table table-sm align-middle bg-white shadow-sm">
        <thead><tr><th>Pesanan</th><th>Lokasi</th><th>Mulai</th><th>Selesai</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            @php
                $start = $o->histories->firstWhere('new_status', 'preparing')?->created_at;
                $end = $o->histories->firstWhere('new_status', 'ready')?->created_at;
            @endphp
            <tr>
                <td>{{ $o->order_code }}</td>
                <td>{{ $o->table ? 'Meja ' . $o->table->table_number : 'Takeaway' }}</td>
                <td>{{ $start?->format('d/m H:i') ?? '-' }}</td>
                <td>{{ $end?->format('d/m H:i') ?? '-' }}</td>
                <td><x-status-badge :status="$o->status" /></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada riwayat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links() }}
@endsection
