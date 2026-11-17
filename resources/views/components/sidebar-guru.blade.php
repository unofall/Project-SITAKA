<aside id="sidebarGuru" class="sitaka-sidebar d-flex flex-column flex-shrink-0 text-white shadow-lg">
    {{-- Sidebar Header --}}
    <div class="sidebar-header p-3 px-4 d-flex align-items-center justify-content-between border-bottom border-success border-opacity-20">
        <a href="{{ route('admin-guru.dashboard') }}" class="d-flex align-items-center gap-2.5 text-white text-decoration-none">
            <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                 style="width: 42px; height: 42px; background: #2E7D5B; color: #fff;">
                <span class="font-heading fw-black fs-4">S</span>
            </div>
            <div class="d-flex flex-column ms-3">
                <div class="d-flex align-items-center gap-1.5">
                    <span class="font-heading fw-black fs-5 text-white lh-1">SITAKA</span>
                    <span class="badge bg-warning text-dark fw-bold rounded-pill" style="font-size: 0.6rem;">GURU</span>
                </div>
                <small class="text-white-50" style="font-size: 0.68rem; letter-spacing: 0.3px;">
                    TK ADE IRMA
                </small>
            </div>
        </a>
        <button class="btn btn-sm btn-link text-white-50 d-lg-none p-0 text-decoration-none" id="btnCloseSidebar" aria-label="Tutup sidebar">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-menu flex-grow-1 overflow-y-auto px-3 py-3">
        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block" style="font-size: 0.68rem; letter-spacing: 0.8px;">
            Menu Pendidik
        </small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="{{ route('admin-guru.dashboard') }}" class="nav-link sidebar-link {{ request()->routeIs('admin-guru.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill me-3 fs-6"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-person-circle me-3 fs-6"></i> Profil Saya
                </a>
            </li>
        </ul>

        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block" style="font-size: 0.68rem; letter-spacing: 0.8px;">
            Aktivitas Harian
        </small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link d-flex align-items-center justify-content-between">
                    <div>
                        <i class="bi bi-clock-history me-3 fs-6 text-warning"></i> Absensi Saya
                    </div>
                    <span class="badge bg-success rounded-pill px-2 py-0.5" style="font-size: 0.6rem;">Online</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-calendar2-check-fill me-3 fs-6"></i> Absensi Siswa
                </a>
            </li>
        </ul>

        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block" style="font-size: 0.68rem; letter-spacing: 0.8px;">
            Kelas & Rapor
        </small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-people-fill me-3 fs-6"></i> Data Siswa Kelas
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-journal-check me-3 fs-6"></i> Penilaian Nilai Rapot
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-file-earmark-spreadsheet me-3 fs-6"></i> Rekap Absensi
                </a>
            </li>
        </ul>
    </div>

    {{-- Footer --}}
    <div class="sidebar-footer p-3 border-top border-success border-opacity-20 bg-black bg-opacity-15">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=120&q=80"
                     alt="Bu Siti Rahmawati" class="rounded-circle object-fit-cover shadow-sm" style="width: 38px; height: 38px;">
                <div class="overflow-hidden">
                    <strong class="text-white d-block text-truncate small">Bu Siti Rahmawati</strong>
                    <small class="text-white-50 d-block" style="font-size: 0.7rem;">Wali Kelas TK A-1</small>
                </div>
            </div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-link text-white-50 p-1 hover-white" title="Keluar ke Beranda">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </a>
        </div>
    </div>
</aside>
