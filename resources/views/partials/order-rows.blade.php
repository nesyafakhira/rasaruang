@php use App\Support\Format; @endphp
<div class="table-responsive">
    <table class="table table-sm align-middle bg-white shadow-sm mb-0">
        <thead><tr><th>Nomor</th><th>Waktu</th><th>Customer</th><th>Lokasi</th><th>Total</th><th>Status</th><th>Bayar</th><th></th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            <tr>
                <td class="fw-semibold">{{ $o->order_code }}</td>
                <td>{{ $o->created_at->format('d/m H:i') }}</td>
                <td>{{ $o->user?->name }}</td>
                <td>{{ $o->table ? 'Meja ' . $o->table->table_number : 'Takeaway' }}</td>
                <td>{{ Format::rupiah($o->total_price) }}</td>
                <td><x-status-badge :status="$o->status" /></td>
                <td>{{ Format::PAYMENT_STATUS[$o->payment_status] ?? '-' }}</td>
                <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="{{ route($showRoute, $o->id) }}">Buka</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-secondary text-center py-4">Tidak ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
