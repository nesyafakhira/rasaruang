@extends('layouts.dashboard')
@section('page_title', $menu->exists ? 'Ubah Menu' : 'Tambah Menu')
@section('content')
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" enctype="multipart/form-data" style="max-width: 40rem"
      action="{{ $menu->exists ? route('manager.menus.update', $menu->id) : route('manager.menus.store') }}">
    @csrf
    @if ($menu->exists) @method('PUT') @endif

    <div class="mb-3"><label class="form-label" for="name">Nama</label>
        <input id="name" name="name" class="form-control" maxlength="150" required value="{{ old('name', $menu->name) }}"></div>
    <div class="mb-3"><label class="form-label" for="category_id">Kategori</label>
        <select id="category_id" name="category_id" class="form-select" required>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) old('category_id', $menu->category_id) === $c->id)>{{ $c->name }}</option>@endforeach
        </select></div>
    <div class="mb-3"><label class="form-label" for="description">Deskripsi</label>
        <textarea id="description" name="description" class="form-control" rows="3" maxlength="1000">{{ old('description', $menu->description) }}</textarea></div>
    <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label" for="price">Harga (Rp)</label>
            <input id="price" name="price" type="number" min="0" max="100000000" step="1" class="form-control" required value="{{ old('price', (int) $menu->price) }}"></div>
        <div class="col-md-4 mb-3"><label class="form-label" for="stock">Stok</label>
            <input id="stock" name="stock" type="number" min="0" max="100000" class="form-control" required value="{{ old('stock', $menu->stock ?? 0) }}"></div>
        <div class="col-md-4 mb-3"><label class="form-label" for="spice_level">Tingkat pedas</label>
            <select id="spice_level" name="spice_level" class="form-select">
                @foreach (\App\Support\Format::SPICE as $k => $v)<option value="{{ $k }}" @selected(old('spice_level', $menu->spice_level) === $k)>{{ $v }}</option>@endforeach
            </select></div>
    </div>
    <div class="mb-3"><label class="form-label" for="image">Gambar (jpg/png/webp, maks. 2 MB)</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control"></div>
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $menu->is_available))>
        <label class="form-check-label" for="is_available">Tersedia untuk dipesan</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-dark" href="{{ route('manager.menus.index') }}">Batal</a>
</form>
@endsection
