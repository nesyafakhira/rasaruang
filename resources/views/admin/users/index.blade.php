@extends('layouts.dashboard')
@section('page_title', 'Pengguna')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama / email" maxlength="100" aria-label="Cari">
        <select name="role" class="form-select" aria-label="Role">
            <option value="">Semua role</option>
            @foreach ($roles as $r)<option value="{{ $r->value }}" @selected($filter === $r->value)>{{ $r->label() }}</option>@endforeach
        </select>
        <button class="btn btn-outline-dark">Cari</button>
    </form>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah pengguna</a>
</div>
<div class="table-responsive">
    <table class="table table-sm align-middle bg-white shadow-sm">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role->label() }}</td>
                <td>{!! $u->is_active ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' !!}</td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.users.edit', $u->id) }}">Ubah</a>
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="d-inline" data-confirm="Hapus akun {{ $u->email }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
