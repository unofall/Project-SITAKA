{{-- Main Public Navbar --}}
<nav class="navbar navbar-expand-lg navbar-sitaka sticky-top py-3">
    <div class="container">
        {{-- Logo Brand --}}
        <a class="navbar-brand d-flex align-items-center gap-2">
            <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                style="width: 44px; height: 44px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(8px); overflow: hidden;">

                <img src="{{ asset('assets/img/logo_tk.png') }}" alt="Logo TK Ade Irma"
                    style="width: 100%; height: 100%; object-fit: contain; padding: 5px;">
            </div>
            <div class="d-flex flex-column pt-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="font-heading fw-black fs-4 text-sitaka-dark lh-1">SITAKA</span>
                    <span class="badge bg-sitaka-light text-sitaka-dark fw-bold rounded-pill px-2 py-0.5"
                        style="font-size: 0.65rem;">
                        TK ADE IRMA
                    </span>
                </div>
                <small class="text-muted fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.3px;">
                    Sistem Informasi TK Ade Irma
                </small>
            </div>
        </a>

        {{-- Mobile Hamburger Toggle Button --}}
        <button class="navbar-toggler border-0 p-2 rounded-xl shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#sitakaNavbarMenu" aria-controls="sitakaNavbarMenu" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navbar Menu Items & Actions --}}
        <div class="collapse navbar-collapse" id="sitakaNavbarMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1 py-2 py-lg-0">
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="/">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('tentang') ? 'active' : '' }}"
                        href="{{ route('tentang') }}">
                        Tentang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('program') ? 'active' : '' }}"
                        href="{{ route('program') }}">
                        Program
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('guru') ? 'active' : '' }}"
                        href="{{ route('guru') }}">
                        Guru
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('fasilitas') ? 'active' : '' }}"
                        href="{{ route('fasilitas') }}">
                        Fasilitas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('galeri') ? 'active' : '' }}"
                        href="{{ route('galeri') }}">
                        Galeri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('berita*') ? 'active' : '' }}"
                        href="{{ route('berita') }}">
                        Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('ppdb*') ? 'active' : '' }}"
                        href="{{ route('ppdb.info') }}">
                        PPDB
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-sitaka {{ request()->routeIs('kontak') ? 'active' : '' }}"
                        href="{{ route('kontak') }}">
                        Kontak
                    </a>
                </li>
            </ul>

            {{-- Action Buttons (Masuk & PPDB) --}}
            <div
                class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 pt-2 pt-lg-0 border-top border-lg-0">
                <a href="/login" class="btn btn-sitaka-outline btn-sm">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </a>
                <a href="/register" class="btn btn-sitaka-primary btn-sm">
                    <i class="bi bi-pencil-square"></i> Daftar
                </a>
            </div>
        </div>
    </div>
</nav>
