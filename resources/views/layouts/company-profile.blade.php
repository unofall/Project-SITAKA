<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIATAKA — Sistem Informasi Akademik TK Ade Irma')</title>
    <meta name="description" content="@yield('meta_description', 'SIATAKA — Sistem Informasi Akademik TK Ade Irma. Temani Langkah Kecil, Tumbuhkan Masa Depan Besar. Pendidikan anak usia dini berkarakter, ceria, dan unggul.')">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232E7D5B'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z'/></svg>">

    <!-- Google Fonts: Plus Jakarta Sans & Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS (Animate On Scroll) CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- SIATAKA Custom Theme Stylesheet -->
    <style>
        :root {
            --sitaka-primary: #2E7D5B;
            --sitaka-dark: #1F5C43;
            --sitaka-light: #E8F5EE;
            --sitaka-mint: #F2FAF5;
            --sitaka-yellow: #F6C453;
            --sitaka-orange: #F59E6B;
            --sitaka-text: #1F2937;
            --sitaka-muted: #6B7280;
            --sitaka-white: #FFFFFF;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--sitaka-text);
            background-color: var(--sitaka-mint);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Nunito', 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            color: var(--sitaka-dark);
        }

        .bg-sitaka-primary { background-color: var(--sitaka-primary) !important; }
        .bg-sitaka-dark    { background-color: var(--sitaka-dark) !important; }
        .bg-sitaka-light   { background-color: var(--sitaka-light) !important; }
        .bg-sitaka-mint    { background-color: var(--sitaka-mint) !important; }
        .bg-sitaka-yellow  { background-color: var(--sitaka-yellow) !important; }
        .bg-sitaka-orange  { background-color: var(--sitaka-orange) !important; }

        .text-sitaka-primary { color: var(--sitaka-primary) !important; }
        .text-sitaka-dark    { color: var(--sitaka-dark) !important; }
        .text-sitaka-yellow  { color: var(--sitaka-yellow) !important; }
        .text-sitaka-orange  { color: var(--sitaka-orange) !important; }
        .text-sitaka-muted   { color: var(--sitaka-muted) !important; }

        .border-sitaka-primary { border-color: var(--sitaka-primary) !important; }
        .border-sitaka-light   { border-color: var(--sitaka-light) !important; }

        .rounded-xl { border-radius: 0.875rem !important; }
        .rounded-2xl { border-radius: 1.25rem !important; }
        .rounded-3xl { border-radius: 1.75rem !important; }

        .btn-sitaka-primary {
            background-color: var(--sitaka-primary);
            color: #ffffff !important;
            font-weight: 700;
            border-radius: 0.875rem;
            padding: 0.72rem 1.6rem;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 14px rgba(46, 125, 91, 0.25);
            text-decoration: none;
        }
        .btn-sitaka-primary:hover {
            background-color: var(--sitaka-dark);
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(31, 92, 67, 0.35);
        }

        .btn-sitaka-outline {
            background-color: transparent;
            color: var(--sitaka-primary) !important;
            font-weight: 700;
            border: 2px solid var(--sitaka-primary);
            border-radius: 0.875rem;
            padding: 0.62rem 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-sitaka-outline:hover {
            background-color: var(--sitaka-primary);
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(46, 125, 91, 0.2);
        }

        .btn-sitaka-yellow {
            background-color: var(--sitaka-yellow);
            color: #1F2937 !important;
            font-weight: 800;
            border-radius: 0.875rem;
            padding: 0.72rem 1.6rem;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(246, 196, 83, 0.35);
            text-decoration: none;
        }
        .btn-sitaka-yellow:hover {
            background-color: #f3b631;
            color: #111827 !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(246, 196, 83, 0.45);
        }

        .card-sitaka {
            background-color: #ffffff;
            border-radius: 1.25rem;
            border: 1px solid rgba(46, 125, 91, 0.08);
            box-shadow: 0 8px 24px -4px rgba(31, 92, 67, 0.06);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .card-sitaka:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px -6px rgba(31, 92, 67, 0.12);
            border-color: rgba(46, 125, 91, 0.2);
        }

        .badge-sitaka-light {
            background-color: var(--sitaka-light);
            color: var(--sitaka-dark);
            font-weight: 700;
            font-size: 0.825rem;
            padding: 0.42rem 0.95rem;
            border-radius: 2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .badge-sitaka-yellow {
            background-color: #FEF3D6;
            color: #8C5302;
            font-weight: 700;
            font-size: 0.825rem;
            padding: 0.42rem 0.95rem;
            border-radius: 2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .navbar-sitaka {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(46, 125, 91, 0.08);
        }
        .navbar-sitaka.scrolled {
            box-shadow: 0 10px 25px -5px rgba(31, 92, 67, 0.08);
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
        }

        .nav-link-sitaka {
            font-weight: 600;
            color: #374151 !important;
            padding: 0.5rem 0.9rem !important;
            border-radius: 0.6rem;
            transition: all 0.2s ease;
        }
        .nav-link-sitaka:hover,
        .nav-link-sitaka.active {
            color: var(--sitaka-primary) !important;
            background-color: var(--sitaka-light);
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 1.25rem;
            cursor: pointer;
        }
        .gallery-item img {
            transition: transform 0.45s ease;
            width: 100%;
            height: 240px;
            object-fit: cover;
        }
        .gallery-item:hover img {
            transform: scale(1.08);
        }
        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(31, 92, 67, 0.05) 0%, rgba(31, 92, 67, 0.85) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.25rem;
            color: #ffffff;
        }
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .back-to-top {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background-color: var(--sitaka-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(46, 125, 91, 0.35);
            border: none;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
        }
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        .back-to-top:hover {
            background-color: var(--sitaka-dark);
            color: #fff;
            transform: translateY(-3px);
        }
    </style>

    @stack('styles')
</head>
<body>
    {{-- Header & Navbar --}}
    @include('components.navbar')

    {{-- Main Page Content --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Lightbox Modal for Gallery Preview --}}
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-2xl border-0 overflow-hidden shadow-2xl">
                <div class="modal-header border-0 pb-0 bg-white">
                    <h5 class="modal-title font-heading fs-6" id="galleryModalLabel">Dokumentasi Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 text-center bg-white">
                    <img id="galleryModalImg" src="" alt="Dokumentasi TK Ade Irma" class="img-fluid rounded-xl shadow-sm mb-2" style="max-height: 70vh; object-fit: contain;">
                    <p id="galleryModalCaption" class="text-muted small mb-0 mt-2 font-medium"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Back to Top Button --}}
    <button id="btnBackToTop" class="back-to-top" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up fs-5"></i>
    </button>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- AOS (Animate On Scroll) JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Global Vanilla JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize AOS Animation
            AOS.init({
                duration: 800,
                once: true,
                offset: 50,
                easing: 'ease-out-cubic'
            });

            // Navbar scroll listener
            const navbar = document.querySelector('.navbar-sitaka');
            const backToTopBtn = document.getElementById('btnBackToTop');

            window.addEventListener('scroll', function () {
                if (window.scrollY > 40) {
                    if (navbar) navbar.classList.add('scrolled');
                    if (backToTopBtn) backToTopBtn.classList.add('show');
                } else {
                    if (navbar) navbar.classList.remove('scrolled');
                    if (backToTopBtn) backToTopBtn.classList.remove('show');
                }
            });

            // Back to top click handler
            if (backToTopBtn) {
                backToTopBtn.addEventListener('click', function () {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // Gallery Lightbox Modal Handler
            const galleryModalEl = document.getElementById('galleryModal');
            if (galleryModalEl) {
                const galleryModal = new bootstrap.Modal(galleryModalEl);
                const modalImg = document.getElementById('galleryModalImg');
                const modalCaption = document.getElementById('galleryModalCaption');
                const modalTitle = document.getElementById('galleryModalLabel');

                document.querySelectorAll('.gallery-trigger').forEach(function (el) {
                    el.addEventListener('click', function () {
                        const imgSrc = this.getAttribute('data-img-src') || this.querySelector('img')?.getAttribute('src');
                        const caption = this.getAttribute('data-caption') || '';
                        const title = this.getAttribute('data-title') || 'Dokumentasi Kegiatan';

                        if (imgSrc && modalImg) {
                            modalImg.setAttribute('src', imgSrc);
                            if (modalCaption) modalCaption.textContent = caption;
                            if (modalTitle) modalTitle.textContent = title;
                            galleryModal.show();
                        }
                    });
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
