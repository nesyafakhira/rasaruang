@extends('layouts.dashboard')
@section('page_title', 'Menu')
@section('content')
@php use App\Support\Format; @endphp
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari menu" maxlength="100" aria-label="Cari menu">
        <select name="category" class="form-select" aria-label="Kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected($cat === $c->id)>{{ $c->name }}</option>@endforeach
        </select>
        <button class="btn btn-outline-dark">Cari</button>
    </form>
    <a href="{{ route('manager.menus.create') }}" class="btn btn-primary">Tambah menu</a>
</div>
<div class="table-responsive">
    <table class="table table-sm align-middle bg-white shadow-sm">
        <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Pedas</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($menus as $m)
            <tr>
                <td>{{ $m->name }}</td>
                <td>{{ $m->category?->name }}</td>
                <td>{{ Format::rupiah($m->price) }}</td>
                <td>{{ $m->stock }}</td>
                <td>{{ Format::SPICE[$m->spice_level] ?? '-' }}</td>
                <td>{!! $m->is_available ? '<span class="badge text-bg-success">Tersedia</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' !!}</td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('manager.menus.edit', $m->id) }}">Ubah</a>
                    <form method="POST" action="{{ route('manager.menus.destroy', $m->id) }}" class="d-inline" data-confirm="Hapus menu {{ $m->name }}? Riwayat transaksi tetap tersimpan.">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada menu.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $menus->links() }}
@endsection
