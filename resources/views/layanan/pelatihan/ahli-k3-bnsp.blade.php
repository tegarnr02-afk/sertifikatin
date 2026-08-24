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
                        <li>Sertifikat Ahli K3 Umum BNSP</li>
                        <li>Kartu Kompetensi Ahli K3 Umum BNSP</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Ahli K3 Umum BNSP adalah seorang profesional yang memiliki sertifikasi dari Badan Nasional Sertifikasi
                        Profesi (BNSP) di bidang Keselamatan dan Kesehatan Kerja (K3). Sertifikasi ini menunjukkan bahwa individu
                        tersebut memiliki kompetensi dan kualifikasi yang dibutuhkan untuk mengelola, mengawasi, dan memastikan
                        penerapan K3 di tempat kerja sesuai dengan peraturan perundang-undangan yang berlaku.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pelatihan Ahli K3 BNSP</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div class="price-label">Online</div>
                            <div class="price-value">Rp 3.500.000</div>
                        </div>
                        <div class="price-item ">
                            <div class="price-label">Offline</div>
                            <div class="price-value">Rp 4.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ul class="check-list">
                        <li>Scan E-KTP</li>
                        <li>Pas Foto Berlatar Merah</li>
                        <li>Surat Keterangan Kerja (Opsional)</li>
                        <li>Curriculum Vitae (CV)</li>
                        <li>Ijazah dengan pendidikan minimal SLTA</li>
                    </ul>
                </div>

                {{-- Durasi --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-clock"></i> Durasi Pelatihan</h2>
                    <div class="durasi-grid">
                        <div class="durasi-item">
                            <div class="durasi-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                            <div class="durasi-label">Bimbingan Teknis</div>
                            <div class="durasi-value">3 Hari</div>
                        </div>
                        <div class="durasi-item">
                            <div class="durasi-icon"><i class="fas fa-clipboard-check"></i></div>
                            <div class="durasi-label">Asesmen</div>
                            <div class="durasi-value">1 Hari</div>
                        </div>
                    </div>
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

/* Durasi grid */
.durasi-grid {
    display: flex;
    gap: 12px;
}
.durasi-item {
    flex: 1;
    text-align: center;
    border: 1px solid #E5E7EB;
    border-radius: 10px;
    padding: 16px 12px;
    background: #FAFAFA;
}
.durasi-icon {
    font-size: 22px;
    color: #1E3A5F;
    margin-bottom: 8px;
}
.durasi-label {
    font-size: 12.5px;
    color: #6B7280;
    margin-bottom: 4px;
}
.durasi-value {
    font-size: 18px;
    font-weight: 800;
    color: #2563EB;
}
</style>

@endsection