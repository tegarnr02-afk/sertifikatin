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
                        <li>Dokumen SMAP</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7;margin-bottom:10px">
                        Penerapan Sistem Manajemen Anti Penyuapan (SMAP) merupakan upaya untuk mendeteksi, mencegah, dan menangani terhadap perilaku penyuapan baik di sektor publik, swasta, dan nirlaba, penyuapan oleh organisasi, penyuapan oleh personel yang bertindak atas nama organisasi atau untuk keuntungannya, penyuapan oleh rekan bisnis maupun penyuapan langsung dan tidak langsung serta mematuhi peraturan perundang-undangan yang terkait dengan anti penyuapan dan komitmen sukarela yang sesuai.
                    </p>
                    <p style="font-size:13.5px;">
                        <a href="https://sertifikatin.com/blogs/dokumen-smap" target="_blank" style="color:#880f06;font-weight:600;">
                            <i class="fas fa-external-link-alt" style="font-size:11px;margin-right:4px"></i>Selengkapnya tentang Dokumen SMAP
                        </a>
                    </p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen SMAP</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Akta Pendirian dan Akta Perubahan</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Pengesahan dari Kemenhukam</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">NIB</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">SBU</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">NPWP</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Company Profile</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">Organisasi Chart / Struktur Organisasi</div></li>
                        <li class="step-item"><div class="step-num">8</div><div class="step-text">Job Description (jika ada)</div></li>
                        <li class="step-item"><div class="step-num">9</div><div class="step-text">Penanggung Jawab Badan Usaha (PJBU)</div></li>
                        <li class="step-item"><div class="step-num">10</div><div class="step-text">Kop Surat Organisasi</div></li>
                        <li class="step-item"><div class="step-num">11</div><div class="step-text">Logo Organisasi</div></li>
                        <li class="step-item"><div class="step-num">12</div><div class="step-text">Cap Perusahaan dan Tandatangan Direktur</div></li>
                        <li class="step-item"><div class="step-num">13</div><div class="step-text">Nama pegawai dan jabatan serta tandatangan</div></li>
                        <li class="step-item"><div class="step-num">14</div><div class="step-text">Nama rekanan dan PIC serta tandatangan</div></li>
                        <li class="step-item"><div class="step-num">15</div><div class="step-text">Ruang Lingkup Organisasi berdasarkan NIB</div></li>
                    </ol>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Biaya Dokumen SMAP</h2>
                    <div style="margin-bottom:10px;padding:8px 14px;background:#F0FFF4;border-radius:6px;border:1px solid #86EFAC;">
                        <p style="font-size:13px;color:#166534;font-weight:600;margin:0"><i class="fas fa-bolt" style="margin-right:6px"></i>Proses Dokumen: <strong>2 Hari Kerja*</strong></p>
                    </div>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Kecil</div>
                            <div class="price-value">Rp 2.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div class="price-label">Menengah</div>
                            <div class="price-value">Rp 2.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div class="price-label">Besar</div>
                            <div class="price-value">Rp 2.500.000</div>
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