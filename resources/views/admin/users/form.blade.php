@extends('layouts.dashboard')
@section('page_title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('content')
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" style="max-width: 32rem" autocomplete="off"
      action="{{ $user->exists ? route('admin.users.update', $user->id) : route('admin.users.store') }}">
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label" for="name">Nama</label>
        <input id="name" name="name" class="form-control" maxlength="100" required value="{{ old('name', $user->name) }}"></div>
    <div class="mb-3"><label class="form-label" for="email">Email</label>
        <input id="email" name="email" type="email" class="form-control" maxlength="150" required value="{{ old('email', $user->email) }}"></div>
    <div class="mb-3"><label class="form-label" for="role">Role</label>
        <select id="role" name="role" class="form-select">
            @foreach ($roles as $r)<option value="{{ $r->value }}" @selected(old('role', $user->role?->value ?? 'customer') === $r->value)>{{ $r->label() }}</option>@endforeach
        </select></div>
    <div class="mb-3"><label class="form-label" for="password">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input id="password" name="password" type="password" class="form-control" maxlength="72" autocomplete="new-password" @required(! $user->exists)></div>
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
        <label class="form-check-label" for="is_active">Akun aktif</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-dark" href="{{ route('admin.users.index') }}">Batal</a>
</form>
@endsection
