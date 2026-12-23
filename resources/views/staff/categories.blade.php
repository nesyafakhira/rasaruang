@extends('layouts.dashboard')
@section('page_title', 'Kategori')
@section('content')
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route($area . '.categories.store') }}" class="row g-2 mb-4">
    @csrf
    <div class="col-md-4"><input name="name" class="form-control" placeholder="Nama kategori" maxlength="100" required aria-label="Nama kategori"></div>
    <div class="col-md-5"><input name="description" class="form-control" placeholder="Deskripsi (opsional)" maxlength="500" aria-label="Deskripsi"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
</form>
@foreach ($categories as $c)
    <form method="POST" action="{{ route($area . '.categories.update', $c->id) }}" id="c{{ $c->id }}">@csrf @method('PUT')</form>
@endforeach
<div class="table-responsive">
<table class="table align-middle bg-white shadow-sm">
    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Menu</th><th></th></tr></thead>
    <tbody>
    @foreach ($categories as $c)
        <tr>
            <td><input form="c{{ $c->id }}" name="name" class="form-control form-control-sm" value="{{ $c->name }}" maxlength="100" required aria-label="Nama"></td>
            <td><input form="c{{ $c->id }}" name="description" class="form-control form-control-sm" value="{{ $c->description }}" maxlength="500" aria-label="Deskripsi"></td>
            <td>{{ $c->menus_count }}</td>
            <td class="text-end text-nowrap">
                <button form="c{{ $c->id }}" class="btn btn-sm btn-outline-dark">Simpan</button>
                <form method="POST" action="{{ route($area . '.categories.destroy', $c->id) }}" class="d-inline" data-confirm="Hapus kategori {{ $c->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
