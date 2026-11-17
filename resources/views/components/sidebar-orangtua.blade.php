<aside id="sidebarOrangTua" class="sitaka-sidebar d-flex flex-column flex-shrink-0 text-white shadow-lg">
    {{-- Sidebar Header --}}
    <div class="sidebar-header p-3 px-4 d-flex align-items-center justify-content-between border-bottom border-success border-opacity-20">
        <a href="{{ route('orang-tua.dashboard') }}" class="d-flex align-items-center gap-2.5 text-white text-decoration-none">
            <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                 style="width: 42px; height: 42px; background: #2E7D5B; color: #fff;">
                <span class="font-heading fw-black fs-4">S</span>
            </div>
            <div class="d-flex flex-column ms-3">
                <div class="d-flex align-items-center gap-1.5">
                    <span class="font-heading fw-black fs-5 text-white lh-1">SIATAKA</span>
                    <span class="badge bg-warning text-dark fw-bold rounded-pill" style="font-size: 0.6rem;">WALI MURID</span>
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

    {{-- Child Badge Pill --}}
    <div class="px-3 pt-3 pb-2">
        <div class="p-2.5 rounded-2xl bg-white bg-opacity-10 border border-white border-opacity-15 d-flex align-items-center gap-2.5">
            <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                👧
            </div>
            <div class="overflow-hidden">
                <span class="text-white d-block small fw-bold text-truncate">Aisyah Putri</span>
                <small class="text-white-50 d-block" style="font-size: 0.68rem;">NIK: 3171012345670001</small>
            </div>
        </div>
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-menu flex-grow-1 overflow-y-auto px-3 py-2">
        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block" style="font-size: 0.68rem; letter-spacing: 0.8px;">
            Menu Orang Tua
        </small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="{{ route('orang-tua.dashboard') }}" class="nav-link sidebar-link {{ request()->routeIs('orang-tua.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill me-2.5 fs-6"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-person-lines-fill me-2.5 fs-6"></i> Profil & Data Anak
                </a>
            </li>
        </ul>

        <small class="text-uppercase text-white-50 fw-bold px-3 mb-2 d-block" style="font-size: 0.68rem; letter-spacing: 0.8px;">
            Akademik & PPDB
        </small>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link d-flex align-items-center justify-content-between">
                    <div>
                        <i class="bi bi-file-earmark-text-fill me-2.5 fs-6 text-warning"></i> Status PPDB
                    </div>
                    <span class="badge bg-success rounded-pill px-2 py-0.5" style="font-size: 0.6rem;">Diterima</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-calendar2-check-fill me-2.5 fs-6"></i> Kehadiran Anak
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-journal-bookmark-fill me-2.5 fs-6"></i> Rapor Perkembangan
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link sidebar-link">
                    <i class="bi bi-folder-check me-2.5 fs-6"></i> Dokumen Berkas
                </a>
            </li>
        </ul>
    </div>

    {{-- Footer --}}
    <div class="sidebar-footer p-3 border-top border-success border-opacity-20 bg-black bg-opacity-15">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <div class="rounded-circle bg-sitaka-light text-sitaka-dark d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 38px; height: 38px;">
                    OT
                </div>
                <div class="overflow-hidden">
                    <strong class="text-white d-block text-truncate small">Bapak/Ibu Rahmat</strong>
                    <small class="text-white-50 d-block" style="font-size: 0.7rem;">Wali Murid</small>
                </div>
            </div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-link text-white-50 p-1 hover-white" title="Keluar ke Beranda">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </a>
        </div>
    </div>
</aside>
