<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lupa Kata Sandi — SIATAKA TK Ade Irma</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SITAKA Custom CSS -->
    <link rel="stylesheet" href="{{ url('assets/sitaka.css') }}">

    <style>
        body {
            background-color: #F2FAF5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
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
    </style>
</head>
<body>

<div class="w-100" style="max-width: 440px;">
    {{-- Brand Logo --}}
    <div class="text-center mb-4">
        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
            <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                 style="width: 46px; height: 46px; background: #2E7D5B; color: #fff;">
                <span class="font-heading fw-black fs-4">S</span>
            </div>
            <div class="text-start">
                <h4 class="font-heading fw-black text-sitaka-dark mb-0 fs-4 lh-1">SIATAKA</h4>
                <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-0.5" style="font-size: 0.65rem;">
                    TK ADE IRMA
                </span>
            </div>
        </a>
    </div>

    {{-- Card Form --}}
    <div class="card-sitaka p-4 p-md-5 bg-white shadow-lg border-0">
        <div class="text-center mb-4">
            <div class="rounded-circle bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                <i class="bi bi-key-fill fs-3"></i>
            </div>
            <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Lupa Kata Sandi?</h3>
            <p class="text-sitaka-muted small mb-0">
                Jangan khawatir. Masukkan alamat email akun Anda yang terdaftar, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
            </p>
        </div>

        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Tautan reset kata sandi telah dikirim ke email Anda! Silakan periksa kotak masuk atau spam.'); window.location.href = '{{ route('login') }}';">
            @csrf

            <div class="mb-4">
                <label for="email" class="form-label small fw-bold text-sitaka-dark">Alamat Email Terdaftar</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 rounded-start-xl text-muted">
                        <i class="bi bi-envelope-fill"></i>
                    </span>
                    <input type="email" id="email" name="email" required
                           class="form-control form-control-sitaka border-start-0 rounded-end-xl shadow-none"
                           placeholder="namaanda@email.com">
                </div>
            </div>

            <button type="submit" class="btn btn-sitaka-primary w-100 py-2.5 mb-3">
                <i class="bi bi-send-fill"></i> Kirim Tautan Atur Ulang
            </button>
        </form>

        <div class="text-center pt-3 border-top border-light">
            <a href="{{ route('login') }}" class="text-sitaka-primary fw-bold text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Masuk
            </a>
        </div>
    </div>
</div>

</body>
</html>
