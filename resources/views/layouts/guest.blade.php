<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') &middot; {{ config('app.name', 'RentCar Bandung') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex flex-column min-vh-100 justify-content-center py-4">

    <div class="container" style="max-width: 520px;">

        {{-- Merek aplikasi: satu-satunya navigasi di halaman login/register --}}
        <div class="text-center mb-4">
            <a href="{{ url('/') }}" class="text-decoration-none text-dark">
                <span class="fs-3 fw-bold">RentCar</span>
                <span class="fs-3 fw-light text-primary">Bandung</span>
            </a>
            <p class="text-muted small mb-0">Sewa mobil mudah, jadwal jelas, tanpa bentrok.</p>
        </div>

        <div class="card">
            <div class="card-body p-4 p-md-5">
                @include('partials.alerts')
                @yield('content')
            </div>
        </div>

        <p class="text-center text-muted small mt-4 mb-0">
            &copy; {{ date('Y') }} RentCar Bandung &middot; Tugas Pengganti UTS
        </p>
    </div>

    @stack('scripts')
</body>
</html>
