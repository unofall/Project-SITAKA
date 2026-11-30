<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>Hasil Pendaftaran PPDB — TK Ade Irma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/sitaka.css') }}">
    <style>
        @include('auth._bukti-style') body {
            background: #f2faf5;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .result-wrapper {
            max-width: 850px;
            margin: 32px auto;
            padding: 0 16px;
        }

        .paper {
            background: white;
            padding: 32px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(31, 92, 67, .08);
        }

        .result-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin: 18px 0;
        }

        .btn-green {
            background: #2e7d5b;
            color: #fff;
            border: 1px solid #2e7d5b;
        }

        .btn-green:hover {
            background: #1f5c43;
            color: #fff;
        }

        .data-table th,
        .data-table td {
            padding: 8px;
        }

        h2 {
            font-size: 15px;
        }

        h1 {
            font-size: 22px;
        }

        @media(max-width:576px) {
            .paper {
                padding: 18px;
            }

            .data-table th {
                width: 40%;
            }
        }

        @page {
            size: A4 portrait;
            margin: 14mm 15mm;
        }

        @media print {
            body {
                background: white;
                font-size: 11px;
                color: #203d30
            }

            .no-print {
                display: none !important
            }

            .result-wrapper {
                max-width: none;
                margin: 0;
                padding: 0
            }

            .paper {
                padding: 0;
                border: 0;
                box-shadow: none;
                border-radius: 0
            }

            .data-table th,
            .data-table td {
                padding: 4px 6px
            }

            h2 {
                font-size: 12px
            }

            h1 {
                font-size: 18px
            }
        }
    </style>
</head>

<body>
    <main class="result-wrapper">
        <div class="no-print alert alert-success border-0 rounded-3">
            <strong><i class="bi bi-check-circle-fill me-2"></i>Formulir berhasil dikirim!</strong>
            <div class="small mt-1">Unduh atau cetak bukti pendaftaran. Simpan dengan aman sebelum menutup sesi browser
                ini.</div>
        </div>
        <div class="result-actions no-print">
            <a href="{{ route('ppdb.pdf') }}" class="btn btn-green"><i class="bi bi-file-earmark-pdf me-1"></i> Download
                PDF</a>
            <button type="button" onclick="window.print()" class="btn btn-outline-success"><i
                    class="bi bi-printer me-1"></i> Cetak</button>
            <a href="{{ route('ppdb.info') }}" class="btn btn-light ms-auto">Kembali ke Informasi</a>
        </div>
        <article class="paper">@include('auth._bukti')</article>
    </main>
</body>

</html>
