<aside id="sidebarAdmin" class="sitaka-sidebar d-flex flex-column flex-shrink-0 text-white shadow-lg">
    {{-- SIDEBAR HEADER / BRAND --}}
    <div
        class="sidebar-header p-3 px-4 d-flex align-items-center justify-content-between border-bottom border-success border-opacity-20">
        <a href="/super-admin/dashboard"
            class="d-flex align-items-center gap-2.5 text-white text-decoration-none">
            <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                style="width:42px;height:42px;background:#2E7D5B;color:#fff;">
                <img src="{{ asset('assets/img/logo_tk_biru.png') }}" alt="Logo TK Ade Irma"
                    style="width: 100%; height: 100%; object-fit: contain; padding: 5px;">
            </div>
            <div class="d-flex flex-column ms-3">
                <div class="d-flex align-items-center gap-1.5">
                    <span class="font-heading fw-black fs-5 text-white lh-1">SITAKA</span>
                    <span class="badge bg-warning text-dark fw-bold rounded-pill" style="font-size:.6rem;">ADMIN</span>
                </div>
                <small class="text-white-50" style="font-size:.68rem;letter-spacing:.3px;">TK ADE IRMA</small>
            </div>
        </a>
        {{-- CLOSE BUTTON MOBILE --}}
        <button class="btn btn-sm btn-link text-white-50 d-lg-none p-0 text-decoration-none" id="btnCloseSidebar"
            aria-label="Tutup sidebar">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    {{-- SIDEBAR NAVIGATION --}}
    <div class="sidebar-menu flex-grow-1 overflow-y-auto px-3 py-3">
        {{-- MENU UTAMA --}}
        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block"
            style="font-size:.68rem;letter-spacing:.8px;">Menu Utama</small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="/super-admin/dashboard"
                    class="nav-link sidebar-link {{ request()->is('super-admin/dashboard*') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill me-3 fs-6"></i> Dashboard
                </a>
            </li>
        </ul>

        {{-- MANAJEMEN DATA --}}
        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block"
            style="font-size:.68rem;letter-spacing:.8px;">Manajemen Data</small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="/super-admin/data-user"
                    class="nav-link sidebar-link {{ request()->is('super-admin/data-user*') ? 'active' : '' }}">
                    <i class="bi bi-person-fill me-3 fs-6"></i> Data User
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/data-guru"
                    class="nav-link sidebar-link {{ request()->is('super-admin/data-guru*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill me-3 fs-6"></i> Data Guru
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/data-siswa"
                    class="nav-link sidebar-link {{ request()->is('super-admin/data-siswa*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-3 fs-6"></i> Data Siswa
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/data-orang-tua"
                    class="nav-link sidebar-link {{ request()->is('super-admin/data-orang-tua*') ? 'active' : '' }}">
                    <i class="bi bi-person-heart me-3 fs-6"></i> Data Orang Tua
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/data-kelas"
                    class="nav-link sidebar-link {{ request()->is('super-admin/data-kelas*') ? 'active' : '' }}">
                    <i class="bi bi-building me-3 fs-6"></i> Data Kelas & Rombel
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/data-tahun-ajaran"
                    class="nav-link sidebar-link {{ request()->is('super-admin/data-tahun-ajaran*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3 me-3 fs-6"></i> Tahun Ajaran
                </a>
            </li>
        </ul>

        {{-- LAYANAN SISWA & PPDB --}}
        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block"
            style="font-size:.68rem;letter-spacing:.8px;">Layanan Siswa & PPDB</small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="/super-admin/data-ppdb"
                    class="nav-link sidebar-link d-flex align-items-center justify-content-between {{ request()->is('super-admin/data-ppdb*') ? 'active' : '' }}">
                    <div>
                        <i class="bi bi-file-earmark-check-fill me-3 fs-6 text-warning"></i> Verifikasi PPDB
                    </div>
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-0.5"
                        style="font-size:.65rem;">Baru</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/absensi-guru"
                    class="nav-link sidebar-link {{ request()->is('super-admin/absensi-guru*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check-fill me-3 fs-6"></i> Absensi Guru
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/absensi-siswa"
                    class="nav-link sidebar-link {{ request()->is('super-admin/absensi-siswa*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check-fill me-3 fs-6"></i> Absensi Siswa
                </a>
            </li>
        </ul>

        {{-- INFORMASI & PENGATURAN --}}
        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block"
            style="font-size:.68rem;letter-spacing:.8px;">Informasi & Pengaturan</small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="/super-admin/berita"
                    class="nav-link sidebar-link {{ request()->is('super-admin/berita*') ? 'active' : '' }}">
                    <i class="bi bi-newspaper me-3 fs-6"></i> Berita & Artikel
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/galeri"
                    class="nav-link sidebar-link {{ request()->is('super-admin/galeri*') ? 'active' : '' }}">
                    <i class="bi bi-images me-3 fs-6"></i> Galeri Sekolah
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/profil-sekolah"
                    class="nav-link sidebar-link {{ request()->is('super-admin/profil-sekolah*') ? 'active' : '' }}">
                    <i class="bi bi-info-circle-fill me-3 fs-6"></i> Profil Sekolah
                </a>
            </li>
            <li class="nav-item">
                <a href="/super-admin/pengaturan"
                    class="nav-link sidebar-link {{ request()->is('super-admin/pengaturan*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill me-3 fs-6"></i> Pengaturan Sistem
                </a>
            </li>
        </ul>
    </div>

    {{-- SIDEBAR FOOTER / USER INFO & LOGOUT --}}
    <div class="sidebar-footer p-3 border-top border-success border-opacity-20 bg-black bg-opacity-15">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <div class="rounded-circle bg-white text-sitaka-dark d-flex align-items-center justify-content-center fw-bold shadow-sm"
                    style="width:38px;height:38px;">
                    AD
                </div>
                <div class="overflow-hidden">
                    <strong class="text-white d-block text-truncate small">Admin Utama</strong>
                    <small class="text-white-50 d-block" style="font-size:.7rem;">Super Admin</small>
                </div>
            </div>
            <a href="/logout" class="btn btn-sm btn-link text-white-50 p-1 hover-white"
                title="Keluar ke Beranda">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </a>
        </div>
    </div>
</aside>
