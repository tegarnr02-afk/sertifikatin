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
                        <li>Sertifikat Calon Ahli K3 Umum KEMNAKER RI</li>
                        <li>Surat Keputusan Penunjukan (SKP) AK3U KEMNAKER RI <span class="benefit-note">*</span></li>
                        <li>Kartu Tanda Kewenangan (Lisensi) AK3U KEMNAKER RI <span class="benefit-note">*</span></li>
                        <li>Dokumentasi Pelatihan</li>
                        <li>Modul dan Materi</li>
                    </ul>
                    <div class="benefit-note-box">
                        <i class="fas fa-info-circle"></i>
                        SKP dan Lisensi diberikan bagi utusan perusahaan. Peserta Personal bisa mengurus SKP dan Lisensi jika sudah bekerja.
                    </div>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Ahli K3 Umum (AK3U) adalah tenaga teknis berkeahlian khusus yang membantu pemerintah dalam mengawasi
                        penerapan Keselamatan dan Kesehatan Kerja (K3) di tempat kerja sesuai peraturan perundang-undangan.
                        Pelatihan AK3U diselenggarakan oleh Kementerian Ketenagakerjaan (Kemnaker) RI dan bertujuan untuk
                        membekali peserta dengan pengetahuan dan keterampilan dalam penerapan K3.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pelatihan Ahli K3 Umum</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div>
                                <div class="price-label">Fresh Graduate</div>
                                <div class="price-desc">Lulus maksimal 1 tahun</div>
                            </div>
                            <div class="price-value">Rp 5.000.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">Non Perusahaan</div>
                            <div class="price-value">Rp 6.000.000</div>
                        </div>
                        <div class="price-item ">
                            <div class="price-label">Perusahaan</div>
                            <div class="price-value">Rp 7.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan Dokumen --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ul class="check-list">
                        <li>Scan Ijazah Minimal D3/S1</li>
                        <li>Curriculum Vitae / CV</li>
                        <li>Scan KTP</li>
                        <li>Pas Foto (Background Merah)</li>
                        <li>Surat Keterangan Kerja (Bagi Utusan Perusahaan)</li>
                        <li>Mengisi Pakta Integritas</li>
                    </ul>
                </div>

                {{-- Alur --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Alur Pendaftaran &amp; Pelatihan</h2>

                    <h3 class="sub-section-title">1. Pendaftaran</h3>
                    <ul class="check-list" style="margin-bottom:14px">
                        <li>Lengkapi formulir pendaftaran dengan data diri, riwayat pendidikan, pengalaman kerja, dan informasi lainnya yang diperlukan.</li>
                        <li>Unggah dokumen persyaratan yang diminta (foto, scan ijazah, KTP, dll.).</li>
                    </ul>

                    <h3 class="sub-section-title">2. Pelatihan</h3>
                    <ul class="check-list" style="margin-bottom:14px">
                        <li>Peserta wajib mengikuti pelatihan Ahli K3 Umum yang diselenggarakan oleh lembaga pelatihan terakreditasi.</li>
                        <li><strong>Durasi:</strong> 12 hari efektif dengan materi teori dan praktik.</li>
                        <li><strong>Materi:</strong> Peraturan perundangan, identifikasi bahaya, pengendalian risiko, dan penerapan SMK3.</li>
                    </ul>

                    <h3 class="sub-section-title">3. Ujian Sertifikasi</h3>
                    <ul class="check-list" style="margin-bottom:14px">
                        <li><strong>Ujian Tulis:</strong> Diselenggarakan oleh Kemnaker setelah pelatihan selesai.</li>
                        <li><strong>Ujian Praktik:</strong> Menguji kemampuan peserta dalam mengidentifikasi bahaya dan menerapkan prinsip-prinsip K3 di tempat kerja.</li>
                    </ul>

                    <h3 class="sub-section-title">4. Sertifikasi</h3>
                    <ul class="check-list">
                        <li>Peserta yang lulus ujian mendapatkan sertifikat Ahli K3 Umum dari Kemnaker.</li>
                        <li>Sertifikat disertai lisensi resmi yang berlaku selama periode tertentu (biasanya 3 tahun).</li>
                        <li>Lisensi perlu diperpanjang sebelum masa berlakunya habis untuk tetap dapat berpraktik sebagai Ahli K3 Umum.</li>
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

/* Sub-section title */
.sub-section-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #1E3A5F;
    margin: 0 0 8px 0;
    padding-bottom: 5px;
    border-bottom: 1px solid #F3F4F6;
}

/* Benefit note */
.benefit-note { color: #880f06; font-weight: 700; margin-left: 2px; }
.benefit-note-box {
    margin-top: 12px;
    background: #F0F9FF;
    border: 1px solid #BAE6FD;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    color: #0369A1;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    line-height: 1.5;
}
.benefit-note-box i { margin-top: 2px; flex-shrink: 0; }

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
.price-desc { font-weight: 400; font-size: 12px; color: #9CA3AF; margin-top: 2px; }
.price-value { font-weight: 700; font-size: 15px; color: #880f06; white-space: nowrap; }
</style>

@endsection