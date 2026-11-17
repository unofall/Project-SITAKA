<footer id="kontak" class="bg-sitaka-dark text-white pt-5 pb-4 mt-auto border-top border-success border-opacity-25 position-relative overflow-hidden">
    {{-- Subtle decorative background light --}}
    <div class="position-absolute bottom-0 start-0 translate-middle-y rounded-circle bg-success opacity-10" style="width: 380px; height: 380px; filter: blur(80px); pointer-events: none;"></div>
    <div class="position-absolute top-0 end-0 translate-middle-y rounded-circle bg-warning opacity-10" style="width: 320px; height: 320px; filter: blur(90px); pointer-events: none;"></div>

    <div class="container position-relative z-1">
        <div class="row g-4 g-lg-5 mb-5">
            {{-- Column 1: School Identity --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm"
                         style="width: 44px; height: 44px; background: #2E7D5B; color: #fff;">
                        <span class="font-heading fw-bolder fs-4">S</span>
                    </div>
                    <div>
                        <h4 class="font-heading fw-black mb-0 text-white fs-4 lh-1">SIATAKA</h4>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-0.5 mt-1" style="font-size: 0.7rem;">
                            TK ADE IRMA
                        </span>
                    </div>
                </div>

                <p class="text-white-50 small leading-relaxed mb-4">
                    Memberikan pengalaman belajar yang menyenangkan, aman, dan penuh kasih di <strong>TK Ade Irma</strong> untuk membangun generasi yang cerdas, mandiri, kreatif, dan berakhlak mulia.
                </p>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-10 py-2 px-3 rounded-pill small">
                        <i class="bi bi-shield-check text-warning me-1"></i> Terakreditasi "A"
                    </span>
                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-10 py-2 px-3 rounded-pill small">
                        <i class="bi bi-mortarboard text-success me-1"></i> NPSN: 20108921
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" aria-label="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>

            {{-- Column 2: Tautan Menu Cepat --}}
            <div class="col-lg-2 col-md-6 col-6" data-aos="fade-up" data-aos-delay="200">
                <h6 class="font-heading fw-bold text-white mb-3 text-uppercase tracking-wider" style="font-size: 0.85rem;">
                    Menu Utama
                </h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li>
                        <a href="/" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tentang') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Tentang Sekolah
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('program') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Program Belajar
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('guru') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Dewan Guru & Staf
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('fasilitas') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Fasilitas Belajar
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('galeri') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Galeri Ceria
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 3: Layanan PPDB & Akademik --}}
            <div class="col-lg-3 col-md-6 col-6" data-aos="fade-up" data-aos-delay="300">
                <h6 class="font-heading fw-bold text-white mb-3 text-uppercase tracking-wider" style="font-size: 0.85rem;">
                    PPDB & Akademik
                </h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li>
                        <a href="{{ route('ppdb.info') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Informasi PPDB 2026
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Pendaftaran Online
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Portal Orang Tua
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Portal Guru & Staff
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none hover-white transition">
                            <i class="bi bi-chevron-right text-warning small me-1"></i> Portal Administrator
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 4: Kontak & Alamat Sekolah --}}
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <h6 class="font-heading fw-bold text-white mb-3 text-uppercase tracking-wider" style="font-size: 0.85rem;">
                    Kontak & Alamat
                </h6>
                <ul class="list-unstyled d-flex flex-column gap-3 small text-white-50">
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-geo-alt-fill text-warning fs-6 mt-0.5"></i>
                        <span>Jl. Ade Irma Suryani No. 15, Kec. Harapan Mulia, Kota Jakarta, Indonesia</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-warning fs-6"></i>
                        <span>(021) 1234-5678 / 5679</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-whatsapp text-success fs-6"></i>
                        <span>+62 812-3456-7890 (Panitia PPDB)</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-fill text-warning fs-6"></i>
                        <span>info@tkadeirma.sch.id</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-fill text-warning fs-6"></i>
                        <span>Senin – Jumat: 07.30 – 14.00 WIB</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Bar Copyright --}}
        <div class="pt-4 border-top border-white border-opacity-10 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-white-50 small">
            <div>
                © {{ date('Y') }} <strong>SIATAKA — TK Ade Irma</strong>. Seluruh Hak Cipta Dilindungi.
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white-50">Sistem Informasi Akademik Berbasis Laravel 10 & Bootstrap 5</span>
            </div>
        </div>
    </div>
</footer>
