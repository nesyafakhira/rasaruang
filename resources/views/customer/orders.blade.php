@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
@php use App\Support\Format; @endphp
<div class="container rr-section">
    <h1 class="h2 mb-4">Riwayat Pesanan</h1>
    @include('partials.flash')

    @if ($orders->isEmpty())
        <div class="text-center py-5">
            <p class="text-secondary">Belum ada pesanan.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat Menu</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle bg-white shadow-sm">
                <thead><tr><th>Nomor</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($orders as $o)
                    <tr>
                        <td class="fw-semibold">{{ $o->order_code }}</td>
                        <td>{{ $o->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                        <td>{{ Format::rupiah($o->total_price) }}</td>
                        <td><x-status-badge :status="$o->status" /></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-dark" href="{{ route('orders.show', $o->id) }}">Detail</a>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('orders.tracking', $o->id) }}">Lacak</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    @endif
</div>
@endsection
