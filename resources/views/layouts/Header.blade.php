{{-- resources/views/layouts/Header.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('Beranda') }}">ANGGA</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link {{ request()->routeIs('Beranda') ? 'active fw-bold' : '' }}"
                   href="{{ route('Beranda') }}">
                   Beranda
                </a>
                <a class="nav-link {{ request()->routeIs('DataDiri') ? 'active fw-bold' : '' }}"
                   href="{{ route('DataDiri') }}">
                   Data Diri
                </a>
                <a class="nav-link {{ request()->routeIs('Aktivitas*') ? 'active fw-bold' : '' }}"
                   href="{{ route('Aktivitas') }}">
                   Aktivitas
                </a>
                <a class="nav-link {{ request()->routeIs('Kontak') ? 'active fw-bold' : '' }}"
                   href="{{ route('Kontak') }}">
                   Kontak
                </a>
            </div>
        </div>
    </div>
</nav>
