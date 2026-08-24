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
                        <li>Sertifikat Pelatihan BPJPH</li>
                        <li>Sertifikat Kompetensi BNSP</li>
                        <li>Proses Cepat</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7">
                        Sertifikat penyelia halal adalah dokumen resmi yang membuktikan bahwa seseorang memenuhi standar kompetensi sebagai penanggung jawab proses produk halal. Untuk mendapatkannya, seseorang harus memenuhi persyaratan seperti beragama Islam, lulus pelatihan penyelia halal, dan/atau memiliki pengalaman kerja minimal 2 tahun di bidang tersebut. Sertifikat ini dapat diterbitkan oleh Lembaga Sertifikasi Profesi (LSP) yang lisensinya diberikan oleh Badan Nasional Sertifikasi Profesi (BNSP).
                    </p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-clipboard-list"></i> Persyaratan</h2>

                    <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:8px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Persyaratan Dasar</p>
                    <ul class="check-list" style="margin-bottom:14px">
                        <li>Beragama Islam</li>
                        <li>Lulus pelatihan penyelia halal dari lembaga yang terakreditasi</li>
                        <li>Atau, memiliki pengalaman kerja yang relevan sebagai tim manajemen halal di suatu organisasi minimal 2 tahun</li>
                    </ul>

                    <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:8px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Dokumen Pendukung</p>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Kartu Tanda Penduduk (KTP) penyelia halal</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Surat Keputusan (SK) penetapan penyelia halal dari perusahaan</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Daftar Riwayat Hidup (CV)</div></li>
                    </ol>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Penyelia Halal</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 8.500.000</div>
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