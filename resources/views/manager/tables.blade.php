@extends('layouts.dashboard')
@section('page_title', 'Meja')
@section('content')
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('manager.tables.store') }}" class="row g-2 mb-4">
    @csrf
    <div class="col-sm-3"><input name="table_number" class="form-control" placeholder="Nomor meja" maxlength="20" required aria-label="Nomor meja"></div>
    <div class="col-sm-2"><input name="capacity" type="number" min="1" max="50" class="form-control" placeholder="Kapasitas" required aria-label="Kapasitas"></div>
    <div class="col-sm-3"><select name="status" class="form-select" aria-label="Status">@foreach (['available','occupied','reserved'] as $s)<option>{{ $s }}</option>@endforeach</select></div>
    <div class="col-sm-2"><button class="btn btn-primary w-100">Tambah</button></div>
</form>
@foreach ($tables as $t)
    <form method="POST" action="{{ route('manager.tables.update', $t->id) }}" id="t{{ $t->id }}">@csrf @method('PUT')</form>
@endforeach
<div class="table-responsive">
<table class="table align-middle bg-white shadow-sm">
    <thead><tr><th>Nomor</th><th>Kapasitas</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach ($tables as $t)
        <tr>
            <td><input form="t{{ $t->id }}" name="table_number" class="form-control form-control-sm" value="{{ $t->table_number }}" maxlength="20" required aria-label="Nomor"></td>
            <td><input form="t{{ $t->id }}" name="capacity" type="number" min="1" max="50" class="form-control form-control-sm" value="{{ $t->capacity }}" required aria-label="Kapasitas"></td>
            <td><select form="t{{ $t->id }}" name="status" class="form-select form-select-sm" aria-label="Status">@foreach (['available','occupied','reserved'] as $s)<option @selected($t->status === $s)>{{ $s }}</option>@endforeach</select></td>
            <td class="text-end text-nowrap">
                <button form="t{{ $t->id }}" class="btn btn-sm btn-outline-dark">Simpan</button>
                <form method="POST" action="{{ route('manager.tables.destroy', $t->id) }}" class="d-inline" data-confirm="Hapus meja {{ $t->table_number }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
