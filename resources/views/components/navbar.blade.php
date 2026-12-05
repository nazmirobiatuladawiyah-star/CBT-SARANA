<nav class="navbar navbar-expand-lg navbar-light sarana-navbar sticky-top py-2 py-lg-0">
    <div class="container">
        <a class="navbar-brand text-primary d-flex align-items-center gap-2 py-2 fw-bold fs-4 text-decoration-none" href="{{ route('home') }}">
            <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
            <span>SARANA</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
            
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-lg-4">
                <li class="nav-item">
                    <a class="nav-link sarana-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sarana-nav-link" href="{{ route('home') }}#produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sarana-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('home') }}#kategori-koperasi">Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sarana-nav-link" href="{{ route('home') }}#status-layanan">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sarana-nav-link" href="{{ route('home') }}#jadwal">Jadwal</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 py-2 py-lg-0">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <div class="dropdown">
                            <button class="btn navbar-account-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset('images/admin-avatar.svg') }}" alt="Foto profil admin" class="navbar-profile-avatar">
                                <span class="text-truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                                <i class="bi bi-chevron-down small text-secondary"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                <li><h6 class="dropdown-header">Halaman Admin</h6></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2"></i>Buka halaman admin
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="dropdown">
                            <button class="btn navbar-account-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="navbar-user-badge" aria-hidden="true">
                                    <i class="bi bi-person"></i>
                                </span>
                                <span class="text-truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                                <i class="bi bi-chevron-down small text-secondary"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-3 px-3 py-2 fw-semibold btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
