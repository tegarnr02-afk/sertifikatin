@extends('layouts.app')
@section('title', $iso['nama'] . ' – ' . $iso['judul'] . ' | Sertifikatin')

@section('content')

@include('layanan._layout', ['data' => [
    'title'      => $iso['nama'] . ' – ' . $iso['judul'],
    'breadcrumb' => $iso['nama'],
    'kategori'   => 'Sertifikasi ISO',
    'icon'       => $iso['icon'],
    'deskripsi'  => $iso['deskripsi'],
]])

<section class="layanan-body">
    <div class="container">
        <div class="layanan-grid">

            {{-- Konten Utama --}}
            <div>

                {{-- Benefit --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-gift"></i> Benefit yang Didapat</h2>
                    <ul class="check-list">
                        <li>Free Konsultasi</li>
                        <li>Dokumen Hasil Audit</li>
                        <li>Sertifikat ISO</li>
                    </ul>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Sertifikasi {{ $iso['nama'] }}</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div>
                                <div class="price-label">Akreditasi Internasional IACUS</div>
                                <div class="price-desc">Sertifikat + Audit Report</div>
                            </div>
                            <div class="price-value">Rp 4.500.000</div>
                        </div>
                        <div class="price-item">
                            <div>
                                <div class="price-label">Akreditasi Inter-IAF</div>
                                <div class="price-desc">Sertifikat + Audit Report</div>
                            </div>
                            <div class="price-value">Rp 8.500.000</div>
                        </div>
                        <div class="price-item">
                            <div>
                                <div class="price-label">Akreditasi KAN-IAF</div>
                                <div class="price-desc">Sertifikat + Audit Report</div>
                            </div>
                            <div class="price-value">Rp 18.000.000</div>
                        </div>
                        <div class="price-item">
                            <div>
                                <div class="price-label">Pembuatan Dokumen Penerapan + Pendampingan Audit KAN-IAF</div>
                            </div>
                            <div class="price-value">Rp 13.000.000</div>
                        </div>
                        <div class="price-item">
                            <div>
                                <div class="price-label">Akomodasi Audit KAN-IAF</div>
                                <div class="price-desc">Tiket PP & Hotel Auditor</div>
                            </div>
                            <div class="price-value price-note">Free Wilayah Jakarta</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Belum termasuk biaya dokumen penerapan dan kunjungan audit. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Sertifikasi ISO 9001:2025 adalah standar internasional untuk Sistem Manajemen Mutu yang membantu organisasi
                        meningkatkan kualitas produk dan layanan mereka, efisiensi operasional, dan kepuasan pelanggan.
                        Sertifikasi ini memastikan bahwa perusahaan telah menerapkan sistem manajemen yang efektif untuk
                        memenuhi persyaratan kualitas yang ditetapkan.
                    </p>

                    <h3 class="sub-title">Manfaat Sertifikasi ISO 9001:2025</h3>
                    <ul class="check-list">
                        <li>Meningkatkan Kualitas Produk dan Layanan</li>
                        <li>Meningkatkan Efisiensi Operasional</li>
                        <li>Meningkatkan Kepuasan Pelanggan</li>
                        <li>Meningkatkan Daya Saing</li>
                        <li>Memenuhi Persyaratan Hukum dan Regulasi</li>
                    </ul>
                </div>

                {{-- Dokumen Akreditasi Internasional IACUS --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Sertifikasi ISO 9001:2025 Akreditasi Internasional IACUS</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Akta Pendirian dan Akta Perubahan</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Pengesahan dari KEMENKUMHAM</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">NIB dan NPWP</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">SBU / Izin OSS RBA lainnya</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">Company Profile</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Organisasi Chart / Struktur Organisasi</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">Kop Surat Organisasi</div></li>
                        <li class="step-item"><div class="step-num">8</div><div class="step-text">Logo Organisasi</div></li>
                        <li class="step-item"><div class="step-num">9</div><div class="step-text">Cap Perusahaan dan Tandatangan Direktur</div></li>
                        <li class="step-item"><div class="step-num">10</div><div class="step-text">Ruang Lingkup Organisasi berdasarkan NIB</div></li>
                    </ol>
                </div>

                {{-- Dokumen Akreditasi KAN-IAF --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Sertifikasi ISO 9001:2025 Akreditasi KAN-IAF</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Akta Pendirian dan Akta Perubahan</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Pengesahan dari Kemenhukam</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">NIB dan NPWP</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">SBU / Izin OSS RBA lainnya</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">Company Profile</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Organisasi Chart / Struktur Organisasi</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">Job Description (jika ada)</div></li>
                        <li class="step-item"><div class="step-num">8</div><div class="step-text">Penanggung Jawab Badan Usaha (PJBU)</div></li>
                        <li class="step-item"><div class="step-num">9</div><div class="step-text">Kop Surat Organisasi</div></li>
                        <li class="step-item"><div class="step-num">10</div><div class="step-text">Logo Organisasi</div></li>
                        <li class="step-item"><div class="step-num">11</div><div class="step-text">Cap Perusahaan dan Tandatangan Direktur</div></li>
                        <li class="step-item"><div class="step-num">12</div><div class="step-text">Nama pegawai dan jabatan serta tandatangan</div></li>
                        <li class="step-item"><div class="step-num">13</div><div class="step-text">Nama rekanan dan PIC serta tandatangan</div></li>
                        <li class="step-item"><div class="step-num">14</div><div class="step-text">Ruang Lingkup Organisasi berdasarkan NIB</div></li>
                    </ol>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses sertifikasi {{ $iso['nama'] }}?</div>
                            <div class="faq-a">Proses sertifikasi umumnya membutuhkan waktu 2–4 bulan tergantung kesiapan dokumen dan implementasi sistem manajemen di perusahaan Anda.Proses sertifikasi ISO 9001:2025 Akreditasi Internasional IACUS membutuhkan waktu 1-3 hari kerja.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah sertifikat {{ $iso['nama'] }} berlaku internasional?</div>
                            <div class="faq-a">Ya, sertifikat {{ $iso['nama'] }} yang diterbitkan oleh lembaga akreditasi IAF MLA diakui di seluruh dunia.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama masa berlaku sertifikat?</div>
                            <div class="faq-a">Sertifikat {{ $iso['nama'] }} berlaku selama 3 tahun dengan audit surveillance setiap tahun.</div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- akhir kolom kiri --}}

            {{-- Sidebar --}}
            <div>
                @include('layanan._sidebar', ['data' => ['title' => $iso['nama'] . ' – ' . $iso['judul']]])
            </div>

        </div>
        {{-- akhir .layanan-grid --}}
    </div>
    {{-- akhir .container --}}
</section>

<style>
.faq-list { display: flex; flex-direction: column; gap: 14px; }
.faq-item { border: 1px solid #E5E7EB; border-radius: 8px; padding: 14px 16px; }
.faq-q { font-weight: 700; font-size: 14px; color: #1E3A5F; margin-bottom: 6px; }
.faq-a { font-size: 13.5px; color: #6B7280; line-height: 1.6; }

/* Sub title */
.sub-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E3A5F;
    margin: 16px 0 10px;
}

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
    gap: 12px;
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
.price-note { font-size: 13px; color: #059669; }
</style>

@endsection