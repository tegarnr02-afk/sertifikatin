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
                        <li>Kunjungan Audit SMK3</li>
                        <li>Surat Keterangan Lembaga Audit</li>
                        <li>Surat Keterangan Audit Kemnaker</li>
                        <li>Audit Report SMK3</li>
                        <li>Sertifikat SMK3</li>
                        <li>Bendera SMK3 <small style="color:#9CA3AF">*</small></li>
                    </ul>
                    <ul class="bonus-list">
                    <li>🌟 Voucher Pelatihan Ahli K3 Umum <strong style="color:#880f06">Rp 500.000</strong></li>
                    <li>🌟 Free Biaya Akomodasi Kunjungan Audit</li>
                    </ul>
                    <div style="margin-top:10px;padding:10px 14px;background:#FFF5F5;border-radius:8px;border:1px solid #f3c0bc;">
                        <p style="font-size:12px;color:#880f06;font-weight:600;margin-bottom:4px">* Free akomodasi berlaku untuk wilayah:</p>
                        <ul style="font-size:12px;color:#374151;padding-left:16px;margin:0;line-height:1.8">
                            <li>Wilayah Jabodetabek dan sekitarnya</li>
                            <li>Wilayah Kota Surabaya dan sekitarnya</li>
                            <li>Wilayah Kota Bandung dan sekitarnya</li>
                            <li>Wilayah Kota Semarang dan sekitarnya</li>
                            <li>Wilayah Kota Palembang dan sekitarnya</li>
                        </ul>
                    </div>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Audit Sertifikasi SMK3 Kemnaker RI</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7;margin-bottom:10px">
                        Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) merupakan bagian integral dari sistem manajemen perusahaan yang dirancang untuk mengendalikan risiko terkait aktivitas kerja. Tujuannya adalah menciptakan lingkungan kerja yang aman, efisien, dan produktif. Penerapan SMK3 membantu perusahaan dalam mengelola potensi bahaya secara sistematis dan berkelanjutan.
                    </p>
                    <p style="font-size:13.5px;">
                        <a href="https://sertifikatin.com/blogs/sertifikasi-smk3" target="_blank" style="color:#880f06;font-weight:600;">
                            <i class="fas fa-external-link-alt" style="font-size:11px;margin-right:4px"></i>Selengkapnya tentang Sertifikasi SMK3
                        </a>
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Biaya Audit SMK3 &amp; Kunjungan</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">64 Kriteria (Awal)</div>
                                <div class="price-desc">Belum termasuk akomodasi kunjungan audit</div>
                            </div>
                            <div class="price-value">Rp 16.000.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">122 Kriteria (Transisi)</div>
                                <div class="price-desc">Belum termasuk akomodasi kunjungan audit</div>
                            </div>
                            <div class="price-value">Rp 18.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">166 Kriteria (Lanjutan)</div>
                                <div class="price-desc">Belum termasuk akomodasi kunjungan audit</div>
                            </div>
                            <div class="price-value">Rp 21.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Akta Pendirian beserta SK Kemenkumham</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Akta Perubahan beserta SK Kemenkumham</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">NIB RBA</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">NPWP</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">Domisili / SITU</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Sertifikat BPJS Ketenagakerjaan Perusahaan</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">Bukti Bayar BPJS Kesehatan Perusahaan</div></li>
                        <li class="step-item"><div class="step-num">8</div><div class="step-text">Wajib Lapor Ketenagakerjaan Perusahaan (WLKP)</div></li>
                        <li class="step-item"><div class="step-num">9</div><div class="step-text">Struktur Perusahaan lengkap dengan nama karyawan</div></li>
                        <li class="step-item"><div class="step-num">10</div><div class="step-text">Pelaporan Kecelakaan Kerja (KK) dan/atau Penyakit Akibat Kerja (PAK)</div></li>
                        <li class="step-item"><div class="step-num">11</div><div class="step-text">Medical Check Up Direktur dan Karyawan</div></li>
                        <li class="step-item"><div class="step-num">12</div><div class="step-text">Sertifikat Ahli K3 Umum dan SKP Kemnaker</div></li>
                        <li class="step-item"><div class="step-num">13</div><div class="step-text">P2K3 (Panitia Pembina Keselamatan dan Kesehatan Kerja) yang diterbitkan oleh Disnaker Provinsi / Kabupaten / Kota setempat</div></li>
                    </ol>
                </div>

                {{-- Alur Proses --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Alur Proses SMK3</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Pengajuan</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Verifikasi Berkas</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Kunjungan Audit Lapangan</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">Penerbitan SKA (Surat Keterangan Audit) / SKL (Surat Keterangan Lulus)</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">Sertifikat SMK3 Terbit (1 Tahun sekali)</div></li>
                    </ol>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pengurusan {{ $data['breadcrumb'] }}?</div>
                            <div class="faq-a">Durasi proses bervariasi tergantung jenis layanan dan kelengkapan dokumen. Konsultasikan dengan tim kami untuk estimasi waktu yang lebih akurat.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah layanan ini bisa diurus dari seluruh Indonesia?</div>
                            <div class="faq-a">Ya, kami melayani pengurusan dari seluruh Indonesia secara online. Tim kami berpengalaman dalam mengurus berbagai izin dan sertifikasi di berbagai daerah.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah ada garansi keberhasilan pengurusan?</div>
                            <div class="faq-a">Kami berkomitmen memberikan layanan terbaik dan pendampingan penuh. Tim kami berpengalaman dan memahami persyaratan serta prosedur yang berlaku.</div>
                        </div>
                    </div>
                </div>

            </div>

            <div>@include('layanan._sidebar', ['data' => $data])</div>
        </div>
    </div>
</section>

<style>
.bonus-list {
    list-style: none;
    padding-left: 0;
    margin-top: 10px;
}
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