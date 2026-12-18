@php
    $nav = config("navigation.{$role}");
    abort_unless(is_array($nav), 404);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title>@yield('page_title', 'Dashboard') · RasaRuang</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body data-shell="dashboard">
    <a class="rr-skip-link btn btn-dark" href="#main">Lewati ke konten</a>

    <div class="rr-dash">
        <aside id="sidebar" class="offcanvas-lg offcanvas-start rr-sidebar" tabindex="-1" aria-label="Sidebar">
            <div class="offcanvas-header d-lg-none">
                <span class="fw-bold">RasaRuang</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                        data-bs-target="#sidebar" aria-label="Tutup menu"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">
                <div class="d-none d-lg-block mb-4">
                    <div class="fw-bold fs-5">RasaRuang</div>
                    <small class="text-white-50">{{ $nav['label'] }}</small>
                </div>

                <x-dashboard.sidebar :items="$nav['items']" />

                <div class="mt-auto pt-4">
                    <p id="demo-note" class="small text-warning d-none" role="status">Mode demo: logout aktif setelah backend terhubung.</p>
                    <form method="POST" action="{{ url('/logout') }}" data-demo>
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm w-100">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="rr-dash-main">
            <header class="bg-white shadow-sm px-3 py-2 d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-dark btn-sm d-lg-none" data-bs-toggle="offcanvas"
                        data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">Menu</button>
                <h1 class="h5 mb-0">@yield('page_title', 'Dashboard')</h1>
                <span class="ms-auto small text-secondary d-none d-sm-inline">{{ $nav['label'] }}</span>
            </header>

            <main id="main" class="p-3 p-lg-4">
                @yield('content')
            </main>
        </div>
    </div>

    <x-dashboard.confirm-modal />
</body>
</html>
