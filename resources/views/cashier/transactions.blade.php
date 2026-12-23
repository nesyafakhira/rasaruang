@extends('layouts.dashboard')
@section('page_title', 'Transaksi')
@section('content')
<div class="table-responsive">
    <table class="table table-sm align-middle bg-white shadow-sm">
        <thead><tr><th>Tanggal</th><th>Pesanan</th><th>Nominal</th><th>Metode</th><th>Status</th><th>Kasir</th></tr></thead>
        <tbody>
        @forelse ($payments as $p)
            <tr>
                <td>{{ $p->paid_at?->format('d/m/Y H:i') }}</td>
                <td>{{ $p->order?->order_code }}</td>
                <td>{{ \App\Support\Format::rupiah($p->amount) }}</td>
                <td>{{ \App\Support\Format::PAYMENT_METHOD[$p->payment_method] ?? '-' }}</td>
                <td>{{ $p->payment_status === 'paid' ? 'Dibayar' : 'Dikembalikan' }}</td>
                <td>{{ $p->processor?->name ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $payments->links() }}
@endsection
