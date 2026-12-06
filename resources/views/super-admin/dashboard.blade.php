@extends('layouts.super-admin')
@section('title', 'Dashboard Super Admin — SITAKA TK Ade Irma')

@push('styles')
<style>
    #sitakaDashboard { min-width: 0; }
    #sitakaDashboard .dash-stat { display:flex; align-items:center; gap:14px; padding:18px; height:100%; }
    #sitakaDashboard .dash-icon { display:inline-flex; align-items:center; justify-content:center; width:46px; height:46px; border-radius:14px; font-size:1.25rem; flex-shrink:0; }
    #sitakaDashboard .dash-label { color:#64756b; font-size:.78rem; }
    #sitakaDashboard .dash-link { color:inherit; text-decoration:none; display:block; height:100%; }
    #sitakaDashboard .dash-link:hover .dash-stat { box-shadow:0 4px 18px rgba(46,125,91,.12)!important; }
    #sitakaDashboard .dash-link:focus-visible { outline:2px solid #2e7d5b; outline-offset:3px; border-radius:12px; }
    #sitakaDashboard .dash-progress { height:8px; background:#edf2ee; }
    #sitakaDashboard .dash-table th { font-size:.72rem; letter-spacing:.3px; white-space:nowrap; padding:14px 12px; }
    #sitakaDashboard .dash-table td { padding:12px; vertical-align:middle; border-color:#eef2ef; }
    #sitakaDashboard .dash-chart { height:240px; position:relative; }
    #sitakaDashboard .dash-number { overflow-wrap:anywhere; }
    @media(max-width:767px){ #sitakaDashboard .dash-stat{padding:12px;gap:9px;} #sitakaDashboard .dash-icon{width:36px;height:36px;font-size:1rem;} }
</style>
@endpush

@section('content')
@php
    $stats = [
        ['label'=>'Total Siswa','value'=>$totalSiswa,'icon'=>'bi-people-fill','color'=>'success','note'=>$siswaAktif.' siswa aktif','url'=>url('/super-admin/data-siswa')],
        ['label'=>'Siswa Aktif','value'=>$siswaAktif,'icon'=>'bi-person-check-fill','color'=>'primary','note'=>'Seluruh periode','url'=>url('/super-admin/data-siswa')],
        ['label'=>'Guru & Tenaga Kependidikan','value'=>$totalGuru,'icon'=>'bi-person-badge','color'=>'info','note'=>$guruAktif.' guru aktif','url'=>url('/super-admin/data-guru')],
        ['label'=>'Total PPDB','value'=>$totalPpdb,'icon'=>'bi-clipboard-data','color'=>'success','note'=>'Seluruh pendaftaran','url'=>url('/super-admin/data-ppdb')],
        ['label'=>'PPDB Perlu Ditindaklanjuti','value'=>$ppdbMenunggu,'icon'=>'bi-hourglass-split','color'=>'warning','note'=>$ppdbPending.' pending · '.$ppdbDiproses.' diproses','url'=>url('/super-admin/data-ppdb')],
        ['label'=>'PPDB Diterima','value'=>$ppdbDiterima,'icon'=>'bi-check-circle-fill','color'=>'success','note'=>'Seluruh periode','url'=>url('/super-admin/data-ppdb')],
    ];
    $statusList = [
        'pending'=>['Menunggu Verifikasi','warning',$ppdbPending],
        'diproses'=>['Dalam Proses','primary',$ppdbDiproses],
        'diterima'=>['Diterima','success',$ppdbDiterima],
        'ditolak'=>['Ditolak','danger',$ppdbDitolak],
    ];
@endphp
<div id="sitakaDashboard">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Dashboard Super Admin</h1>
            <p class="text-sitaka-muted small mb-0">Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Pantau data TK Ade Irma.</p>
            <small class="text-muted">Data saat halaman dimuat: {{ now()->locale('id')->translatedFormat('l, d F Y H:i') }}</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-light border rounded-xl py-2 px-3" onclick="window.location.reload()"><i class="bi bi-arrow-clockwise me-1"></i> Segarkan Data</button>
            <a href="{{ route('ppdb.daftar') }}" class="btn btn-sm btn-sitaka-primary py-2 px-3"><i class="bi bi-plus-circle me-1"></i> Input Siswa / PPDB</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="status">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
    @endif

    {{-- Tahun ajaran dan semester --}}
    <div class="card-sitaka p-3 p-md-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <div class="dash-icon bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-range"></i></div>
            <div class="flex-grow-1">
                <div class="dash-label">Periode Akademik Aktif</div>
                @if($tahunAktif)
                    <h2 class="fs-5 fw-bold text-sitaka-dark mb-0">{{ $tahunAktif->tahun_ajaran }} · Semester {{ ucfirst($tahunAktif->semester) }}</h2>
                @else
                    <h2 class="fs-6 fw-bold text-sitaka-dark mb-0">{{ $periodeGanda ? 'Lebih dari satu periode aktif' : 'Belum ada periode aktif' }}</h2>
                    <small class="text-muted">Atur periode akademik melalui modul Tahun Ajaran.</small>
                @endif
            </div>
            <div><small class="text-muted d-block">Jumlah kelas pada periode aktif</small><strong class="fs-5">{{ $tahunAktif ? $kelasAktif->count() : '—' }}</strong></div>
        </div>
    </div>

    {{-- Statistik utama --}}
    <div class="row g-3 mb-4">
        @foreach($stats as $stat)
            <div class="col-12 col-sm-6 col-xl-4">
                <a class="dash-link" href="{{ $stat['url'] }}">
                    <div class="card-sitaka dash-stat bg-white border-0 shadow-sm rounded-3xl">
                        <div class="dash-icon bg-{{ $stat['color'] }} bg-opacity-10 text-{{ $stat['color'] }}"><i class="bi {{ $stat['icon'] }}" aria-hidden="true"></i></div>
                        <div class="flex-grow-1">
                            <div class="dash-label">{{ $stat['label'] }}</div>
                            <div class="fs-3 fw-bold text-sitaka-dark lh-sm">{{ number_format($stat['value'],0,',','.') }}</div>
                            <small class="text-muted">{{ $stat['note'] }}</small>
                        </div>
                        <i class="bi bi-chevron-right text-muted" aria-hidden="true"></i>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Kelengkapan identitas akademik --}}
    <div class="card-sitaka p-3 p-md-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div><h2 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1"><i class="bi bi-person-vcard me-2 text-sitaka-primary"></i>Kelengkapan NIS & NISN</h2><small class="text-muted">Nomor induk siswa aktif yang belum diisi oleh sekolah.</small></div>
            <a href="{{ url('/super-admin/data-siswa') }}" class="btn btn-sm btn-outline-success">Kelola Data Siswa</a>
        </div>
        <div class="row g-3">
            @foreach([['Belum memiliki NIS',$belumNis],['Belum memiliki NISN',$belumNisn]] as $item)
                <div class="col-6"><div class="p-3 border rounded-3 h-100"><small class="text-muted">{{ $item[0] }}</small><div class="fs-4 fw-bold text-sitaka-dark">{{ $item[1] }} <small class="fs-6 fw-normal text-muted">siswa</small></div></div></div>
            @endforeach
        </div>
        <small class="text-muted d-block mt-2">Satu siswa dapat termasuk dalam kedua hitungan.</small>
    </div>

    {{-- Grafik PPDB --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-lg-7">
            <div class="card-sitaka p-3 p-md-4 bg-white border-0 shadow-sm rounded-3xl h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div><h2 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Tren Pendaftaran PPDB</h2><small class="text-muted">Enam bulan kalender terakhir, seluruh status</small></div>
                    <span class="small fw-bold text-sitaka-primary">Total: {{ array_sum($chartData) }}</span>
                </div>
                {{-- Fallback tetap terbaca apabila Chart.js belum dimuat oleh layout. --}}
                <div id="ppdbChartFallback">
                    @foreach($chartLabels as $i=>$label)
                        <div class="d-flex justify-content-between border-bottom py-2 small"><span>{{ $label }}</span><strong>{{ $chartData[$i] }}</strong></div>
                    @endforeach
                </div>
                <div id="ppdbChartBox" class="dash-chart" hidden><canvas id="chartPPDB" role="img" aria-label="Grafik jumlah pendaftar PPDB enam bulan terakhir"></canvas></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-sitaka p-3 p-md-4 bg-white border-0 shadow-sm rounded-3xl h-100">
                <h2 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Status Pendaftaran PPDB</h2>
                <small class="text-muted">Seluruh pendaftaran tersimpan</small>
                <div class="mt-4">
                    @foreach($statusList as $item)
                        @php
                            $persen = $totalPpdb > 0 ? round($item[2] / $totalPpdb * 100, 1) : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1"><span>{{ $item[0] }}</span><strong>{{ $item[2] }} ({{ number_format($persen,1,',','.') }}%)</strong></div>
                            <div class="progress dash-progress" role="progressbar" aria-label="{{ $item[0] }}" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar bg-{{ $item[1] }}" style="width:{{ $persen }}%"></div></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Kuota sekolah dan jumlah siswa per kelas --}}
    @php
        $kuotaSekolah = \App\Support\KuotaSekolah::MAKSIMAL;
        $kapasitasIdeal = \App\Support\KuotaSekolah::IDEAL_PER_KELAS;
        $sisaKuotaSekolah = \App\Support\KuotaSekolah::sisa((int) $siswaAktif);
        $persenKuotaSekolah = min(100, round($siswaAktif / $kuotaSekolah * 100));
    @endphp
    <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl mb-4 overflow-hidden">
        <div class="p-3 p-md-4 border-bottom">
            <h2 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1"><i class="bi bi-door-open me-2 text-sitaka-primary"></i>Kuota Sekolah & Kelas</h2>
            <small class="text-muted">Kapasitas ideal {{ $kapasitasIdeal }} siswa per kelas, kuota maksimal {{ $kuotaSekolah }} siswa aktif seluruh TK.</small>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <strong>{{ $siswaAktif }} / {{ $kuotaSekolah }} siswa aktif</strong>
                <span class="badge bg-{{ $sisaKuotaSekolah === 0 ? 'danger' : 'success' }}">{{ $sisaKuotaSekolah === 0 ? 'Kuota TK Penuh' : 'Sisa ' . $sisaKuotaSekolah . ' Kuota TK' }}</span>
            </div>
            <div class="progress dash-progress mt-2">
                <div class="progress-bar bg-{{ $sisaKuotaSekolah === 0 ? 'danger' : 'success' }}" style="width:{{ $persenKuotaSekolah }}%"></div>
            </div>
            <small class="text-muted">Termasuk siswa aktif dari periode sebelumnya.</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 dash-table small">
                <thead class="bg-sitaka-mint text-sitaka-dark"><tr><th>KELAS</th><th>TINGKAT</th><th>SISWA AKTIF / IDEAL</th><th>STATUS KELAS</th></tr></thead>
                <tbody>
                    @forelse($kelasAktif as $kelas)
                        <tr><td class="fw-bold">{{ $kelas->nama_kelas }}</td><td>TK {{ $kelas->tingkat }}</td><td>{{ $kelas->jumlah_siswa }} / {{ $kapasitasIdeal }}</td>
                            <td><span class="badge {{ $kelas->jumlah_siswa >= $kapasitasIdeal ? 'bg-warning bg-opacity-25 text-dark' : 'bg-success bg-opacity-10 text-success' }}">{{ \App\Support\KuotaSekolah::statusKelas((int) $kelas->jumlah_siswa) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">{{ $tahunAktif ? 'Belum ada kelas pada periode aktif.' : 'Periode aktif belum ditetapkan secara tunggal.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pendaftaran terbaru: verifikasi dilakukan pada halaman detail resmi --}}
    <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div><h2 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">PPDB Terbaru & Perlu Ditindaklanjuti</h2><small class="text-muted">Lima pendaftar terbaru berstatus pending atau diproses.</small></div>
            <a href="{{ url('/super-admin/data-ppdb') }}" class="btn btn-sm btn-outline-success">Lihat Semua PPDB <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-sitaka-dark small dash-table">
                <thead class="bg-sitaka-mint text-uppercase"><tr><th>No. Pendaftaran</th><th>Calon Siswa</th><th>Jenis</th><th>Kelompok</th><th>Tanggal Daftar</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
                <tbody>
                    @forelse($ppdbTerbaru as $ppdb)
                        @php
                            $status = $statusList[$ppdb->status_daftar];
                        @endphp
                        <tr>
                            <td class="fw-bold text-sitaka-primary dash-number" style="min-width:145px">{{ $ppdb->no_pendaftaran }}</td>
                            <td class="fw-semibold">{{ $ppdb->nama_calon_siswa }}</td>
                            <td>{{ ['baru'=>'Baru','pindahan'=>'Pindahan'][$ppdb->jenis_pendaftaran] ?? '—' }}</td>
                            <td>{{ $ppdb->pilihan_program ?: 'Belum ditentukan' }}</td>
                            <td>{{ \Carbon\Carbon::parse($ppdb->tgl_daftar)->locale('id')->translatedFormat('d M Y H:i') }}</td>
                            <td><span class="badge bg-{{ $status[1] }} bg-opacity-10 text-{{ $status[1] === 'warning' ? 'dark' : $status[1] }}">{{ $status[0] }}</span></td>
                            <td class="text-center"><a href="{{ url('/super-admin/data-ppdb/'.$ppdb->id) }}" class="btn btn-sm btn-sitaka-primary text-nowrap"><i class="bi bi-eye me-1"></i> Verifikasi</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pendaftar yang menunggu tindak lanjut.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modul berikutnya: tidak ada data dummy --}}
    <div class="card-sitaka p-3 p-md-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
        <div class="d-flex align-items-center gap-3"><div class="dash-icon bg-light text-secondary"><i class="bi bi-calendar2-check"></i></div><div><h2 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Presensi Siswa Hari Ini</h2><small class="text-muted">{{ now()->locale('id')->translatedFormat('l, d F Y') }} · Belum terintegrasi dengan modul absensi.</small></div></div>
        <div class="row g-3 mt-1">
            @foreach([['Hadir','success'],['Izin','info'],['Sakit','warning'],['Alpa','danger']] as $item)
                <div class="col-6 col-md-3"><div class="p-3 rounded-3 border text-center"><small class="text-{{ $item[1] }} fw-bold">{{ $item[0] }}</small><div class="fs-3 fw-bold text-muted">—</div></div></div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    function initDashboard() {
        const canvas = document.getElementById('chartPPDB');
        const box = document.getElementById('ppdbChartBox');
        const fallback = document.getElementById('ppdbChartFallback');
        if (!canvas || !box || !fallback || typeof window.Chart !== 'function') return;
        if (typeof Chart.getChart === 'function' && Chart.getChart(canvas)) return;
        box.hidden = false;
        try {
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{ label: 'Pendaftar', data: @json($chartData), backgroundColor: '#2e7d5b', borderRadius: 6 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
            });
            fallback.hidden = true;
        } catch (error) { box.hidden = true; console.error('Grafik PPDB:', error); }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initDashboard, {once:true});
    else initDashboard();
})();
</script>
@endpush
