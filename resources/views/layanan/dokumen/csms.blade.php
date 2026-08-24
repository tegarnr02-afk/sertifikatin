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
                    <h2 class="section-title"><i class="fas fa-star"></i> Benefit yang Didapat</h2>
                    <ul class="check-list">
                        <li>Free Konsultasi</li>
                        <li>Dokumen CSMS</li>
                        <li>Free Konsultasi Online</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7">
                        CSMS (Contractor Safety Management System) adalah sistem manajemen keselamatan kerja yang diterapkan pada kontraktor. Untuk menyusun CSMS, perusahaan perlu melakukan identifikasi bahaya, penilaian risiko, menyusun prosedur kerja aman, melakukan pelatihan, inspeksi, dan evaluasi. Dokumen yang diperlukan meliputi kebijakan K3, prosedur kerja aman, hasil identifikasi bahaya dan penilaian risiko, serta bukti pelatihan dan inspeksi.
                    </p>
                </div>

                {{-- Persyaratan Dokumen --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen CSMS</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Akta dan SK Kemenkumham</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">NPWP dan NIB perusahaan</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Kop Surat + Stempel + Tanda Tangan Direktur</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">Struktur Organisasi perusahaan</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">Sertifikat SMK3 dari Kemnaker</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Dokumen SOP SMK3</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">BPJS Kesehatan dan Ketenagakerjaan</div></li>
                        <li class="step-item"><div class="step-num">8</div><div class="step-text">Melampirkan Medical Checkup untuk seluruh karyawan (jika ada yang pertahun)</div></li>
                        <li class="step-item"><div class="step-num">9</div><div class="step-text">Melampirkan bukti foto penyerahan seragam kerja kepada karyawan</div></li>
                        <li class="step-item"><div class="step-num">10</div><div class="step-text">Melampirkan data setiap karyawan (Nama, Jabatan, Copy KTP, Kontak Darurat yang bisa dihubungi)</div></li>
                        <li class="step-item"><div class="step-num">11</div><div class="step-text">Laporan Audit SMK3</div></li>
                        <li class="step-item"><div class="step-num">12</div><div class="step-text">Daftar Inventaris APD dan bukti penyerahan APD</div></li>
                        <li class="step-item"><div class="step-num">13</div><div class="step-text">Daftar Inventaris peralatan tanggap darurat (seperti APAR, Smoke Detector, dll)</div></li>
                        <li class="step-item"><div class="step-num">14</div><div class="step-text">Sertifikat Ahli K3 Umum</div></li>
                        <li class="step-item"><div class="step-num">15</div><div class="step-text">Sertifikat Kompetensi lainnya (jika ada)</div></li>
                        <li class="step-item"><div class="step-num">16</div><div class="step-text">List Instruksi / Prosedur kerja di perusahaan</div></li>
                    </ol>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Biaya CSMS</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Pembuatan Dokumen &amp; Pendampingan Sertifikat CSMS</div>
                                <div class="price-desc">Termasuk pendampingan hingga mendapatkan sertifikat CSMS</div>
                            </div>
                            <div class="price-value">Rp 16.000.000</div>
                        </div>
                        <div class="price-item">
                            <div>
                                <div class="price-label">Biaya Penerbitan Sertifikat CSMS</div>
                                <div class="price-desc">Berdasarkan besaran biaya pihak yang mengeluarkan sertifikat CSMS</div>
                            </div>
                            <div class="price-value">Menyesuaikan</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama pengerjaan dokumen {{ $data['breadcrumb'] }}?</div>
                            <div class="faq-a">Pengerjaan dokumen umumnya membutuhkan waktu 7–14 hari kerja tergantung kompleksitas dan kecepatan respon klien dalam memberikan data yang diperlukan.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah dokumen dapat disesuaikan dengan kondisi perusahaan?</div>
                            <div class="faq-a">Ya, seluruh dokumen disusun secara khusus (customized) sesuai dengan proses bisnis, struktur organisasi, dan kebutuhan spesifik perusahaan Anda — bukan template generik.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah ada sesi penjelasan setelah dokumen selesai?</div>
                            <div class="faq-a">Ya, kami menyediakan sesi sosialisasi dan penjelasan dokumen kepada tim internal perusahaan agar dokumen dapat dipahami dan diimplementasikan dengan baik.</div>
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