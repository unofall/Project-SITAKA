<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Super Admin — SIATAKA TK Ade Irma')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SITAKA Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/sitaka.css') }}">


    <!-- Dashboard Core Style -->
    <style>
        :root {
            --sidebar-width: 270px;
            --header-height: 68px;
        }

        body {
            background-color: var(--sitaka-mint);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--sitaka-text);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sitaka-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            background-color: #1F5C43;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sidebar-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.65rem 1rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .sidebar-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-link.active {
            background-color: #E8F5EE !important;
            color: #1F5C43 !important;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Main Content Wrapper */
        .dashboard-main {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        @media (min-width: 992px) {
            .dashboard-main {
                margin-left: var(--sidebar-width);
            }
        }

        @media (max-width: 991.98px) {
            .sitaka-sidebar {
                transform: translateX(-100%);
            }
            .sitaka-sidebar.show {
                transform: translateX(0);
            }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1030;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }

        /* Top Header */
        .dashboard-header {
            height: var(--header-height);
            background-color: #ffffff;
            border-bottom: 1px solid rgba(46, 125, 91, 0.1);
            position: sticky;
            top: 0;
            z-index: 1020;
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- Mobile Sidebar Backdrop --}}
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- Sidebar Super Admin --}}
    @include('components.sidebar-admin')

    {{-- Main Content Area --}}
    <div class="dashboard-main">
        {{-- Top Header / Navbar --}}
        <header class="dashboard-header d-flex align-items-center justify-content-between px-3 px-lg-4 shadow-xs">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light border-0 d-lg-none rounded-xl p-2" id="btnToggleSidebar" aria-label="Toggle menu">
                    <i class="bi bi-list fs-5 text-sitaka-dark"></i>
                </button>

                <div class="d-none d-md-flex align-items-center gap-2">
                    <span class="badge bg-sitaka-light text-sitaka-dark fw-bold rounded-pill px-3 py-1.5" style="font-size: 0.75rem;">
                        <i class="bi bi-mortarboard-fill me-1 text-sitaka-primary"></i> TP 2026/2027 • Semester Ganjil
                    </span>
                </div>
            </div>

            {{-- Right Header Actions --}}
            <div class="d-flex align-items-center gap-3">
                {{-- Quick Link Website Publik --}}
                <a href="/" target="_blank" class="btn btn-sm btn-sitaka-outline d-none d-sm-inline-flex align-items-center gap-1.5 py-1.5 px-3">
                    <i class="bi bi-globe"></i> Lihat Website
                </a>

                {{-- Notification Icon --}}
                <div class="dropdown">
                    <button class="btn btn-sm btn-light rounded-circle position-relative p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px;">
                        <i class="bi bi-bell-fill fs-6 text-sitaka-dark"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1.5 bg-danger border border-white rounded-circle">
                            <span class="visually-hidden">Notifikasi Baru</span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end rounded-2xl shadow-lg border-0 p-2 mt-2" style="width: 290px;">
                        <li class="px-3 py-2 border-bottom">
                            <strong class="small font-heading text-sitaka-dark">Notifikasi Sistem</strong>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-xl p-2.5 small" href="#">
                                <strong class="d-block text-sitaka-dark">Pendaftar PPDB Baru</strong>
                                <small class="text-muted">Aisyah Putri mendaftar ke kelas TK A</small>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-xl p-2.5 small" href="#">
                                <strong class="d-block text-sitaka-dark">Presensi Guru Hari Ini</strong>
                                <small class="text-muted">14 dari 15 guru telah absen masuk</small>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- User Profile Dropdown --}}
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border-0 d-flex align-items-center gap-2 p-1.5 pe-3 rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle bg-sitaka-primary text-white fw-bold d-flex align-items-center justify-content-center shadow-sm" style="width: 34px; height: 34px; font-size: 0.85rem;">
                            AD
                        </div>
                        <div class="text-start d-none d-sm-block">
                            <span class="fw-bold text-sitaka-dark d-block lh-1 small">Super Admin</span>
                            <small class="text-muted" style="font-size: 0.68rem;">Administrator</small>
                        </div>
                        <i class="bi bi-chevron-down text-muted small ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end rounded-2xl shadow-lg border-0 p-2 mt-2" style="min-width: 200px;">
                        <li><a class="dropdown-item rounded-xl small py-2" href="#"><i class="bi bi-person-fill me-2 text-sitaka-primary"></i> Profil Saya</a></li>
                        <li><a class="dropdown-item rounded-xl small py-2" href="#"><i class="bi bi-gear-fill me-2 text-sitaka-primary"></i> Pengaturan</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item rounded-xl small py-2 text-danger" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Main Yield Content --}}
        <main class="flex-grow-1 p-3 p-md-4 p-lg-5">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="py-3 px-4 bg-white border-top border-light text-center text-muted small">
            © {{ date('Y') }} <strong>SIATAKA — TK Ade Irma</strong>. Sistem Informasi Akademik Sekolah.
        </footer>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Vanilla JS Sidebar Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebarAdmin');
            const toggleBtn = document.getElementById('btnToggleSidebar');
            const closeBtn = document.getElementById('btnCloseSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            function toggleSidebar() {
                if (sidebar) sidebar.classList.toggle('show');
                if (backdrop) backdrop.classList.toggle('show');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
            if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
            if (backdrop) backdrop.addEventListener('click', toggleSidebar);
        });
    </script>

    @stack('scripts')
</body>
</html>
