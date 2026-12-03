{{-- Menu area admin, disertakan di setiap halaman admin supaya navigasi konsisten. --}}
<ul class="nav nav-pills gap-2 mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">Dashboard</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
           href="{{ route('admin.categories.index') }}">Kategori</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}"
           href="{{ route('admin.cars.index') }}">Mobil</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.rentals.*') ? 'active' : '' }}"
           href="{{ route('admin.rentals.index') }}">Rental</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"
           href="{{ route('admin.payments.index') }}">Pembayaran</a>
    </li>
</ul>
