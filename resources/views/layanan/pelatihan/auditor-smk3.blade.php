@extends('layouts.app')
@section('title', $data['title'] . ' | Sertifikatin')

@section('content')
@include('layanan._layout', ['data' => $data])

<section class="layanan-body">
    <div class="container">
        <div class="layanan-grid">
            <div>

                {{-- Benefit --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-gift"></i> Benefit yang Didapat</h2>
                    <ul class="check-list">
                        <li>Free Konsultasi</li>
                        <li>Sertifikat Auditor SMK3 KEMNAKER RI</li>
                        <li>Surat Keputusan Penunjukan (SKP) Auditor SMK3 KEMNAKER RI</li>
                        <li>Dokumentasi Pelatihan</li>
                        <li>Modul dan Materi</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Pelatihan Auditor SMK3 adalah program pelatihan yang diselenggarakan untuk mempersiapkan individu menjadi
                        auditor Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) yang kompeten dan profesional. Pelatihan
                        ini bertujuan untuk membekali peserta dengan pengetahuan dan keterampilan yang dibutuhkan untuk melakukan
                        audit SMK3 sesuai dengan peraturan perundang-undangan yang berlaku di Indonesia, khususnya Peraturan
                        Pemerintah Nomor 50 Tahun 2012 tentang Sistem Manajemen K3.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pelatihan Auditor SMK3</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div>
                                <div class="price-label">Online</div>
                            </div>
                            <div class="price-value">Rp 4.000.000</div>
                        </div>
                        <div class="price-item">
                            <div>
                                <div class="price-label">Offline</div>
                            </div>
                            <div class="price-value">Rp 6.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Pelatihan Auditor SMK3</h2>
                    <ul class="check-list">
                        <li>Ijazah Minimal D3/S1</li>
                        <li>E-KTP</li>
                        <li>Curriculum Vitae / CV</li>
                        <li>SKP AK3U yang masih aktif</li>
                        <li>Pas Foto (Background Merah)</li>
                        <li>Surat Keterangan Kerja (Bagi Utusan Perusahaan)</li>
                        <li>Mengisi Pakta Integritas</li>
                    </ul>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Apakah ada ujian di akhir pelatihan?</div>
                            <div class="faq-a">Ya, terdapat ujian tertulis dan/atau praktik di akhir pelatihan. Peserta yang lulus akan mendapatkan sertifikat resmi dari Kemnaker RI atau BNSP.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa kuota peserta per batch?</div>
                            <div class="faq-a">Setiap batch dibatasi pesertanya untuk memastikan kualitas pembelajaran. Segera daftar untuk mendapatkan tempat.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah tersedia pelatihan in-house untuk perusahaan?</div>
                            <div class="faq-a">Ya, kami menyediakan program pelatihan in-house yang dapat disesuaikan dengan jadwal dan kebutuhan perusahaan Anda.</div>
                        </div>
                    </div>
                </div>

            </div>

            <div>@include('layanan._sidebar', ['data' => $data])</div>
        </div>
    </div>
</section>

<style>
.faq-list { display: flex; flex-direction: column; gap: 14px; }
.faq-item { border: 1px solid #E5E7EB; border-radius: 8px; padding: 14px 16px; }
.faq-q { font-weight: 700; font-size: 14px; color: #1E3A5F; margin-bottom: 6px; }
.faq-a { font-size: 13.5px; color: #6B7280; line-height: 1.6; }

/* Desc text */
.desc-text {
    font-size: 13.5px;
    color: #6B7280;
    line-height: 1.7;
    margin-bottom: 4px;
}

/* Harga */
.price-list { display: flex; flex-direction: column; gap: 10px; }
.price-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    background: #FAFAFA;
}
.price-item.highlight {
    background: #FFF5F5;
    border-color: #880f06;
}
.price-label { font-weight: 600; font-size: 14px; color: #1E3A5F; }
.price-desc { font-weight: 400; font-size: 12px; color: #9CA3AF; }
.price-value { font-weight: 700; font-size: 15px; color: #880f06; }
</style>

@endsection