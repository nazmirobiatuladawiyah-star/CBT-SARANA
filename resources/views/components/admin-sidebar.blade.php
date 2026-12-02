<div>
    <div class="admin-mobile-header d-flex d-lg-none align-items-center gap-3 p-3 bg-white border-bottom">
        <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu admin">
            <i class="bi bi-list"></i>
        </button>
        <a href="{{ route('admin.dashboard') }}" class="fw-bold text-primary text-decoration-none">SARANA Admin</a>
    </div>

    <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header d-lg-none border-bottom">
            <h2 class="h5 mb-0 text-primary" id="adminSidebarLabel">Menu Admin</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column h-100">
            <div class="d-none d-lg-flex align-items-center gap-2 px-4 py-4 border-bottom">
                <a href="{{ route('admin.dashboard') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-grid-1x2-fill text-primary fs-4"></i>
                    <span class="fs-5 fw-bold text-primary">SARANA</span>
                </a>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 p-4 border-bottom text-decoration-none text-reset">
                <img src="{{ asset('images/admin-avatar.svg') }}" alt="Foto profil admin" class="admin-profile-avatar">
                <div class="overflow-hidden">
                    <p class="fw-semibold text-dark text-truncate mb-1">{{ auth()->user()->name }}</p>
                    <p class="small text-secondary mb-0">Halaman Admin</p>
                </div>
            </a>

            <nav class="p-3" aria-label="Menu admin">
                <p class="px-3 mb-2 small text-uppercase fw-semibold text-secondary">Menu</p>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a class="admin-sidebar-link" href="{{ route('home') }}">
                    <i class="bi bi-globe2"></i>
                    <span>Home</span>
                </a>

                <a class="admin-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori</span>
                </a>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Produk</span>
                </a>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}" href="{{ route('admin.expenses.index') }}">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Pengeluaran</span>
                </a>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.incomes.*') ? 'active' : '' }}" href="{{ route('admin.incomes.index') }}">
                    <i class="bi bi-box-arrow-in-down"></i>
                    <span>Pemasukan</span>
                </a>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                    <i class="bi bi-tools"></i>
                    <span>Layanan</span>
                </a>
                <a class="admin-sidebar-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}" href="{{ route('admin.schedules.index') }}">
                    <i class="bi bi-calendar-week"></i>
                    <span>Jadwal</span>
                </a>
            </nav>

            <div class="mt-auto p-3 border-top">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-sidebar-link border-0 bg-transparent w-100 text-danger text-start">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
