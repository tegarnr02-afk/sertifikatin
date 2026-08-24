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
                        <li>Modul dan Materi K3</li>
                        <li>Sertifikat Pelatihan</li>
                        <li>Kartu Lisensi</li>
                        <li>Dokumentasi</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Pelatihan K3 (Keselamatan dan Kesehatan Kerja) adalah program pendidikan dan pelatihan yang bertujuan
                        untuk memberikan pengetahuan dan keterampilan kepada peserta mengenai penerapan prinsip-prinsip K3 di
                        tempat kerja. Pelatihan ini penting untuk menciptakan lingkungan kerja yang aman, sehat, dan produktif,
                        serta untuk memenuhi persyaratan peraturan perundang-undangan yang berlaku.
                    </p>

                    <h3 class="sub-section-title" style="margin-top:18px">Jenis-jenis Pelatihan K3 Kemnaker</h3>
                    <div class="training-grid">
                        <div class="training-item"><i class="fas fa-check-circle"></i> Ahli K3 Umum</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Ahli K3 Kimia</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Ahli K3 Listrik</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Teknisi dan Petugas Penyelamat Ruang Terbatas</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Teknisi K3 Listrik</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Ahli K3 Muda Konstruksi</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Operator Penggerak Mula</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Ahli Muda K3 Lingkungan Kerja</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Teknisi Bejana Tekan dan Tangki Timbun</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> K3 Supervisi Perancah</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Tenaga Kerja Bangunan Tinggi Tingkat 2</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Operator Forklift</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Operator Crane Kelas 3</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Auditor SMK3</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Basic Scaffolding</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Ahli K3 Umum (Fresh Graduate)</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Petugas P3K</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Operator Boiler</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Operator Gondola</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Petugas K3 Kimia</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Kebakaran Kelas D, C, B, A</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Operator Alat Berat</div>
                        <div class="training-item"><i class="fas fa-check-circle"></i> Operator Mesin Produksi dan Perkakas Kelas 1</div>
                    </div>
                </div>


                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pelatihan K3</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 4.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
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
    font-size: 14px;
    font-weight: 700;
    color: #1E3A5F;
    margin-bottom: 10px;
    padding-bottom: 6px;
    border-bottom: 2px solid #F3F4F6;
}

/* Training grid */
.training-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}
@media (max-width: 600px) {
    .training-grid { grid-template-columns: 1fr; }
}
.training-item {
    font-size: 13px;
    color: #374151;
    display: flex;
    align-items: flex-start;
    gap: 7px;
    padding: 8px 10px;
    border: 1px solid #F3F4F6;
    border-radius: 6px;
    background: #FAFAFA;
    line-height: 1.5;
}
.training-item i { color: #22C55E; margin-top: 2px; flex-shrink: 0; }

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