<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- @yield dipakai anak view untuk mengisi judul tab browser --}}
    <title>@yield('title', 'Beranda') &middot; {{ config('app.name', 'RentCar Bandung') }}</title>

    {{-- Vite menyisipkan CSS/JS hasil build (Bootstrap 5 ada di dalam app.css) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">

    @include('partials.navbar')

    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('partials.alerts')

            {{-- Isi halaman anak ditempel di sini --}}
            @yield('content')
        </div>
    </main>

    @include('partials.footer')

    {{-- Slot opsional: dipakai nanti untuk <script> khusus halaman --}}
    @stack('scripts')
</body>
</html>
