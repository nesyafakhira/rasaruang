@extends('layouts.app')

@section('title', 'Profil')

@section('content')
{{-- Hapus atribut data-demo saat backend terhubung --}}
<div class="container rr-section" data-page="profile" data-demo>
    <h1 class="h2 mb-4">Profil</h1>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Data diri</h2>
                    <div id="profile-status" class="alert alert-success d-none" role="status"></div>

                    <form id="profile-form" method="POST" action="{{ url('/profile') }}" novalidate>
                        @csrf
                        @method('PATCH')
                        <x-form-field name="name" label="Nama lengkap" autocomplete="name" maxlength="100" />
                        <x-form-field name="email" label="Email" type="email" autocomplete="email" maxlength="150" />
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Ganti password</h2>
                    <div id="password-status" class="alert alert-success d-none" role="status"></div>

                    <form id="password-form" method="POST" action="{{ url('/profile/password') }}" novalidate>
                        @csrf
                        @method('PUT')
                        <x-form-field name="current_password" label="Password saat ini" type="password"
                                      autocomplete="current-password" maxlength="72" :toggle="true" />
                        <x-form-field name="password" label="Password baru" type="password"
                                      autocomplete="new-password" maxlength="72" :toggle="true" />
                        <p class="form-text mt-n2 mb-3">Minimal 8 karakter, kombinasi huruf dan angka.</p>
                        <x-form-field name="password_confirmation" label="Konfirmasi password baru" type="password"
                                      autocomplete="new-password" maxlength="72" :toggle="true" />
                        <button type="submit" class="btn btn-primary">Ganti Password</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Keluar</h2>
                    <div id="logout-status" class="alert alert-info d-none" role="status"></div>
                    <form id="logout-form" method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Keluar dari akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
