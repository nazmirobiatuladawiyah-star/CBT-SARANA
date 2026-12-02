<footer class="mt-5 text-white" style="background-color: #1e3a5f;">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-5">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none mb-3">
                    <i class="bi bi-grid-1x2-fill text-primary fs-4"></i>
                    <span class="fs-5 fw-bold">SARANA</span>
                </a>
                <p class="text-white-50 mb-0">
                    Informasi koperasi, perlengkapan sekolah, dan layanan sekolah dalam satu tempat.
                </p>
            </div>

            <div class="col-6 col-md-3">
                <h2 class="h6 fw-bold mb-3">Navigasi</h2>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('home') }}" class="link-light text-decoration-none">Home</a></li>
                    <li><a href="{{ route('home') }}#kategori-koperasi" class="link-light text-decoration-none">Kategori</a></li>
                    <li><a href="{{ route('home') }}#status-layanan" class="link-light text-decoration-none">Layanan</a></li>
                    <li><a href="{{ route('home') }}#jadwal" class="link-light text-decoration-none">Jadwal</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4">
                <h2 class="h6 fw-bold mb-3">Layanan Sekolah</h2>
                <ul class="list-unstyled d-grid gap-2 text-white-50 mb-0">
                    <li><i class="bi bi-shop me-2"></i>Koperasi sekolah</li>
                    <li><i class="bi bi-printer me-2"></i>Fotokopi</li>
                    <li><i class="bi bi-scissors me-2"></i>Cukur rambut</li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <p class="small text-white-50 mb-0">
            &copy; 2026 SARANA. Semua hak dilindungi.
        </p>
    </div>
</footer>
