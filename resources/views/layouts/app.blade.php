<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SARANA - Sistem Akses Ragam Alat dan Kebutuhan Akademik')</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
        }

        .sarana-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .sarana-navbar .navbar-brand {
            color: #2563eb !important;
            letter-spacing: 0.01em;
        }

        .sarana-nav-link {
            position: relative;
            color: #475569;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.65rem 0.25rem;
            transition: color 0.18s ease;
        }

        .sarana-nav-link:hover,
        .sarana-nav-link:focus-visible {
            color: #2563eb;
        }

        .sarana-nav-link.active {
            color: #2563eb !important;
            font-weight: 600;
        }

        @media (min-width: 992px) {
            .sarana-nav-link {
                padding-top: 1.25rem;
                padding-bottom: 1.25rem;
            }

            .sarana-nav-link::after {
                content: '';
                position: absolute;
                left: 0;
                right: 0;
                bottom: -1px;
                height: 2.5px;
                background-color: #2563eb;
                border-radius: 2px 2px 0 0;
                transform: scaleX(0);
                transform-origin: center;
                transition: transform 0.2s ease;
            }

            .sarana-nav-link.active::after {
                transform: scaleX(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sarana-nav-link,
            .sarana-nav-link::after {
                transition: none;
            }
        }

        .navbar-account-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.75rem 0.35rem 0.4rem;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            color: #1e293b;
            font-size: 0.9rem;
            font-weight: 600;
            transition: border-color 0.18s ease, background-color 0.18s ease;
        }

        .navbar-account-btn:hover,
        .navbar-account-btn:focus-visible {
            border-color: #cbd5e1;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .navbar-profile-avatar {
            width: 30px;
            height: 30px;
            flex: 0 0 auto;
            object-fit: cover;
            border-radius: 50%;
        }

        .navbar-user-badge {
            width: 30px;
            height: 30px;
            flex: 0 0 auto;
            border-radius: 50%;
            background-color: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .btn-primary-custom {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            border-radius: 50px;
            padding: 8px 24px;
            font-weight: 500;
        }

        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .sarana-hero {
            position: relative;
            overflow: hidden;
            min-height: 520px;
            display: flex;
            align-items: center;
            background-color: #edf2f8;
            background-image:
                linear-gradient(90deg, rgba(244, 247, 252, 0.95) 0%, rgba(244, 247, 252, 0.88) 42%, rgba(244, 247, 252, 0.2) 72%, rgba(244, 247, 252, 0) 100%),
                var(--hero-bg);
            background-size: cover;
            background-position: right center;
            background-repeat: no-repeat;
        }

        @media (max-width: 991.98px) {
            .sarana-hero {
                min-height: 440px;
                background-image:
                    linear-gradient(180deg, rgba(244, 247, 252, 0.93) 0%, rgba(244, 247, 252, 0.88) 65%, rgba(244, 247, 252, 0.72) 100%),
                    var(--hero-bg);
                background-position: center bottom;
            }
        }

        .sarana-hero-title {
            font-size: clamp(2rem, 3.8vw, 3.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .sarana-hero-title span {
            color: #2563eb;
        }

        .sarana-hero-subtitle {
            color: #475569;
            font-size: 1.03rem;
            line-height: 1.65;
            max-width: 490px;
        }

        .btn-hero-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.24);
        }

        .btn-hero-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .btn-hero-secondary {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
        }

        .btn-hero-secondary:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .flash-toast-stack {
            position: fixed;
            top: 86px;
            right: 24px;
            z-index: 1080;
            width: min(380px, calc(100vw - 32px));
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            pointer-events: none;
        }

        .flash-toast-card {
            pointer-events: auto;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.9rem 1rem;
            border-radius: 14px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12);
            margin-bottom: 0;
        }

        .flash-toast-card.flash-toast-success {
            border-left: 4px solid #16a34a;
        }

        .flash-toast-card.flash-toast-error {
            border-left: 4px solid #dc2626;
        }

        .flash-toast-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            font-size: 0.95rem;
        }

        .flash-toast-success .flash-toast-icon {
            background-color: #dcfce7;
            color: #15803d;
        }

        .flash-toast-error .flash-toast-icon {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        @media (min-width: 992px) {
            .flash-toast-stack.flash-toast-stack--admin {
                top: 24px;
            }
        }

        @media (max-width: 575.98px) {
            .flash-toast-stack {
                top: 78px;
                right: 16px;
                left: 16px;
                width: auto;
            }
        }

        .carousel-nav-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            padding: 0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .carousel-nav-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(13, 110, 253, 0.25) !important;
        }

        .carousel-nav-button:active {
            transform: translateY(0);
        }

        .badge-category {
            background-color: #e0e7ff;
            color: #3b82f6;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 6px 12px;
            border-radius: 4px;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero-title span {
            color: #2563eb;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .card-custom img {
            height: 240px;
            object-fit: cover;
            width: 100%;
        }

        .hero-card img {
            height: 380px;
            object-fit: cover;
            width: 100%;
        }

        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.85), transparent);
            color: #ffffff;
        }

        .card-overlay h5 {
            margin-bottom: 2px;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .card-overlay p {
            font-size: 0.8rem;
            margin-bottom: 0;
            opacity: 0.8;
        }

        .search-input {
            border-radius: 50px;
            background-color: #e2e8f0;
            border: none;
            padding-left: 38px;
            font-size: 0.9rem;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .auth-shell {
            overflow: hidden;
            border: 0;
            border-radius: 24px;
            box-shadow: 0 24px 70px rgba(15, 23, 42, .12);
        }

        .auth-form-panel {
            padding: clamp(2rem, 5vw, 4rem);
        }

        .auth-input {
            min-height: 48px;
            border-radius: 12px;
        }

        .admin-sidebar {
            --bs-offcanvas-width: 280px;
            background-color: #ffffff;
        }

        .admin-sidebar .offcanvas-body {
            padding: 0;
        }

        .admin-sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: #475569;
            font-weight: 500;
            text-decoration: none;
        }

        .admin-sidebar-link:hover,
        .admin-sidebar-link.active {
            color: #1d4ed8;
            background-color: #eff6ff;
        }

        .admin-sidebar-link-disabled {
            color: #94a3b8;
            cursor: not-allowed;
        }

        .admin-dashboard-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #1d4ed8 0%, #2563eb 60%, #4f8ff7 100%);
        }

        .admin-dashboard-hero::after {
            content: '';
            position: absolute;
            width: 18rem;
            height: 18rem;
            top: -11rem;
            right: -5rem;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            pointer-events: none;
        }

        .admin-dashboard-hero > div {
            position: relative;
            z-index: 1;
        }

        .admin-dashboard-stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex: 0 0 auto;
            border-radius: 14px;
            font-size: 1.15rem;
        }

        .admin-profile-avatar {
            width: 48px;
            height: 48px;
            flex: 0 0 auto;
            object-fit: cover;
            border-radius: 50%;
        }

        .admin-main {
            min-height: 100vh;
            padding: 2rem;
        }

        @media (min-width: 992px) {
            .admin-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                width: 280px;
                visibility: visible;
                transform: none;
                border-right: 1px solid #e2e8f0;
            }

            .admin-sidebar .offcanvas-body {
                overflow-y: auto;
            }

            .admin-main {
                margin-left: 280px;
            }
        }

        @media (max-width: 991.98px) {
            .admin-main {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

    @if (request()->routeIs('admin.*'))
        <x-admin-sidebar />
    @else
        <x-navbar />
    @endif

    {{-- notif --}}
    @if (session('success') || session('error'))
        <div class="flash-toast-stack {{ request()->routeIs('admin.*') ? 'flash-toast-stack--admin' : '' }}" aria-live="polite" aria-atomic="true">
            @if (session('success'))
                <div class="alert alert-dismissible fade show flash-toast-card flash-toast-success" role="alert" data-auto-dismiss="4500">
                    <span class="flash-toast-icon" aria-hidden="true">
                        <i class="bi bi-check-lg"></i>
                    </span>
                    <div class="flex-grow-1 small fw-medium text-dark pe-2">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close position-static p-1 ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-dismissible fade show flash-toast-card flash-toast-error" role="alert" data-auto-dismiss="5500">
                    <span class="flash-toast-icon" aria-hidden="true">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>
                    <div class="flex-grow-1 small fw-medium text-dark pe-2">
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close position-static p-1 ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
        </div>
    @endif

    <main class="{{ request()->routeIs('admin.*') ? 'admin-main' : trim($__env->yieldContent('main_class', 'container my-5')) }}">
        @yield('content')
    </main>

    @unless (request()->routeIs('admin.*'))
        <x-footer />
    @endunless

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-auto-dismiss]').forEach((alertEl) => {
            const delay = Number(alertEl.getAttribute('data-auto-dismiss')) || 4500;
            window.setTimeout(() => {
                if (document.body.contains(alertEl) && window.bootstrap?.Alert) {
                    window.bootstrap.Alert.getOrCreateInstance(alertEl).close();
                }
            }, delay);
        });

        const navLinks = Array.from(document.querySelectorAll('.sarana-nav-link'));
        const updateActiveNavLink = () => {
            const currentUrl = new URL(window.location.href);
            const activeLink = navLinks.find((link) => {
                const linkUrl = new URL(link.href, window.location.origin);

                return linkUrl.pathname === currentUrl.pathname && linkUrl.hash === currentUrl.hash;
            });

            if (!activeLink) {
                return;
            }

            navLinks.forEach((link) => {
                link.classList.toggle('active', link === activeLink);
            });
        };

        updateActiveNavLink();
        window.addEventListener('hashchange', updateActiveNavLink);
    </script>
</body>
</html>
