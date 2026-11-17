<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk ke SITAKA — TK Ade Irma</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- SITAKA Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/sitaka.css') }}">

    <style>
        body {
            background-color: #F2FAF5;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .auth-split-wrapper {
            min-height: 100vh;
        }

        .auth-sidebar {
            background-image:
                linear-gradient(135deg, rgba(31, 92, 67, 0.35), rgba(46, 125, 91, 0.45)),
                url('{{ asset('assets/img/tk-ade-irma.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
        }

        .form-control-sitaka {
            border-radius: 0.875rem;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(46, 125, 91, 0.25);
            background-color: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control-sitaka:focus {
            border-color: #2E7D5B;
            box-shadow: 0 0 0 4px rgba(46, 125, 91, 0.15);
            outline: none;
        }

        .auth-password-group .form-control {
            border-radius: 0.875rem 0 0 0.875rem;
        }

        .auth-password-group .btn {
            border-radius: 0 0.875rem 0.875rem 0;
            border-color: rgba(46, 125, 91, 0.25);
            background-color: #fff;
            color: #2E7D5B;
            min-width: 48px;
        }

        .auth-password-group .btn:hover {
            background-color: #F2FAF5;
            color: #1F5C43;
        }

        .auth-password-group .btn:focus {
            box-shadow: none;
        }

        .auth-password-group .form-control:focus {
            z-index: 3;
        }

        .auth-password-group .btn {
            z-index: 4;
        }

        .auth-password-group .form-control.is-invalid {
            background-image: none;
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0 auth-split-wrapper">

            {{-- KIRI: Visual Branding & Quotes (Desktop Only) --}}
            <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 auth-sidebar text-white">

                {{-- Decorative circles --}}
                <div class="position-absolute top-0 end-0 rounded-circle bg-warning opacity-10"
                    style="width: 400px; height: 400px; filter: blur(70px);"></div>

                <div class="position-absolute bottom-0 start-0 rounded-circle bg-success opacity-10"
                    style="width: 350px; height: 350px; filter: blur(80px);"></div>

                {{-- Top Brand --}}
                <div class="position-relative z-1">
                    <a href="/"
                        class="d-inline-flex align-items-center gap-2 text-white text-decoration-none">
                        <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                            style="width: 46px; height: 46px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(8px); overflow: hidden;">
                            <img src="{{ asset('assets/img/logo_tk.png') }}" alt="Logo TK Ade Irma"
                                style="width: 100%; height: 100%; object-fit: contain; padding: 5px;">
                        </div>
                        <div>
                            <h4 class="font-heading fw-black text-white mb-0 fs-4 lh-1">SITAKA</h4>
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2"
                                style="font-size: 0.65rem;">
                                TK ADE IRMA
                            </span>
                        </div>
                    </a>
                </div>

                {{-- Middle Illustration & Quote --}}
                <div class="position-relative z-1 my-auto py-5" style="max-width: 520px;">
                    <h2 class="font-heading display-6 fw-black text-white mb-3">
                        "Temani Langkah Kecil, Tumbuhkan Masa Depan Besar"
                    </h2>
                    <p class="text-white-80 lead fs-6 mb-4 leading-relaxed">
                        Sistem informasi terintegrasi untuk orang tua memantau perkembangan ananda, guru mengelola
                        kegiatan sentra, dan admin mengelola data sekolah.
                    </p>
                </div>

                {{-- Bottom Footer --}}
                <div class="position-relative z-1 small text-white-50">
                    © {{ date('Y') }} SITAKA — TK Ade Irma. Seluruh Hak Cipta Dilindungi.
                </div>
            </div>

            {{-- KANAN: Form Login --}}
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5 bg-sitaka-mint">
                <div class="w-100" style="max-width: 460px;">

                    {{-- Mobile Brand Logo --}}
                    <div class="text-center d-lg-none mb-4">
                        <a href="/"
                            class="d-inline-flex align-items-center gap-2 text-decoration-none">
                            <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 46px; height: 46px; background: rgba(255, 255, 255, 0); backdrop-filter: blur(8px); overflow: hidden;">
                                <img src="{{ asset('assets/img/logo_tk.png') }}" alt="Logo TK Ade Irma"
                                    style="width: 100%; height: 100%; object-fit: contain; padding: 5px;">
                            </div>
                            <div class="text-start">
                                <h4 class="font-heading fw-black text-sitaka-dark mb-0 fs-4 lh-1">SITAKA</h4>
                                <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-0.5"
                                    style="font-size: 0.65rem;">
                                    TK ADE IRMA
                                </span>
                            </div>
                        </a>
                    </div>

                    {{-- Card Form --}}
                    <div class="card-sitaka p-4 p-md-5 bg-white shadow-lg border-0">
                        <div class="text-start mb-4">
                            <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-1">
                                Masuk ke SITAKA
                            </h3>
                            <p class="text-sitaka-muted small mb-0">
                                Silakan masukkan Email dan Kata Sandi Anda.
                            </p>
                        </div>

                        {{-- Form Login --}}
                        <form action="/auth" method="POST">
                            @csrf

                            {{-- Email --}}
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email
                                </label>
                                <input type="email"
                                    class="form-control form-control-sitaka @error('email') is-invalid @enderror"
                                    id="email" name="email" placeholder="Masukkan email"
                                    value="{{ old('email') }}" autocomplete="email" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    Password
                                </label>

                                <div class="input-group auth-password-group">
                                    <input type="password"
                                        class="form-control form-control-sitaka @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Masukkan password"
                                        autocomplete="current-password" required>

                                    <button class="btn btn-outline-secondary" type="button" id="btnTogglePassword"
                                        aria-label="Tampilkan password" aria-pressed="false">
                                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>

                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Remember Me (Opsional) --}}
                            {{-- <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                        value="1">
                                    <label class="form-check-label small text-muted" for="remember">
                                        Ingat saya
                                    </label>
                                </div>
                            </div> --}}

                            {{-- Button Login --}}
                            <button type="submit" class="btn btn-sitaka-primary w-100">
                                Masuk
                                <i class="bi bi-arrow-right-circle ms-1"></i>
                            </button>
                        </form>

                        {{-- Link Pendaftaran PPDB --}}
                        <div class="text-center pt-3 border-top border-light">
                            <p class="text-muted small mb-0">
                                Belum mendaftarkan calon siswa?
                                <br>
                                <a href="{{ route('ppdb.daftar') }}"
                                    class="text-sitaka-primary fw-bold text-decoration-none d-inline-block mt-1">
                                    Isi Formulir Pendaftaran PPDB Sekarang →
                                </a>
                            </p>
                        </div>
                    </div>

                    {{-- Back to Home --}}
                    <div class="text-center mt-4">
                        <a href="/" class="text-muted small text-decoration-none hover-primary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali ke Halaman Utama
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Vanilla JS: Toggle Password Visibility --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('btnTogglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('togglePasswordIcon');

            if (toggleBtn && passwordInput && eyeIcon) {
                toggleBtn.addEventListener('click', function() {
                    const isPassword = passwordInput.type === 'password';

                    passwordInput.type = isPassword ? 'text' : 'password';

                    eyeIcon.classList.toggle('bi-eye', !isPassword);
                    eyeIcon.classList.toggle('bi-eye-slash', isPassword);

                    toggleBtn.setAttribute('aria-pressed', String(isPassword));
                    toggleBtn.setAttribute(
                        'aria-label',
                        isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                    );
                });
            }
        });
    </script>
</body>

</html>
