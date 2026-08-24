@extends('layouts.app')
@section('title', $bundle['judul'] . ' | Sertifikatin')

@section('content')

@include('layanan._layout', ['data' => [
    'title'      => $bundle['judul'],
    'breadcrumb' => $bundle['judul'],
    'kategori'   => 'Sertifikasi ISO',
    'icon'       => 'fa-layer-group',
    'deskripsi'  => $bundle['deskripsi'],
]])

<section class="layanan-body">
    <div class="container">
        <div class="layanan-grid">
            <div>

                {{-- Benefit --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-star"></i> Benefit yang Didapat</h2>
                    <ul class="check-list">
                        <li>Free Konsultasi</li>
                        <li>Dokumen Hasil Audit</li>
                        <li>Sertifikat ISO 9001, 45001, 14001 Akreditasi Internasional IACUS</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7;margin-bottom:12px">
                        <strong>ISO 9001</strong> adalah standar internasional untuk Sistem Manajemen Mutu yang membantu organisasi meningkatkan kualitas produk dan layanan mereka, efisiensi operasional, dan kepuasan pelanggan. Sertifikasi ini memastikan bahwa perusahaan telah menerapkan sistem manajemen yang efektif untuk memenuhi persyaratan kualitas yang ditetapkan.
                    </p>
                    <p style="font-size:14px;color:#374151;line-height:1.7;margin-bottom:12px">
                        <strong>ISO 14001</strong> adalah pengakuan formal bahwa suatu organisasi telah menerapkan Sistem Manajemen Lingkungan (SML) yang memenuhi standar internasional ISO 14001. Standar ini menetapkan persyaratan untuk sistem manajemen lingkungan yang membantu organisasi untuk mengelola dampak lingkungannya secara efektif dan berkelanjutan.
                    </p>
                    <p style="font-size:14px;color:#374151;line-height:1.7">
                        <strong>ISO 45001</strong> adalah standar internasional untuk sistem manajemen kesehatan dan keselamatan kerja (K3) yang memberikan kerangka kerja bagi organisasi untuk menciptakan lingkungan kerja yang aman, sehat, dan mengurangi risiko kecelakaan. Standar ini bertujuan untuk melindungi pekerja dari cedera dan penyakit akibat kerja, serta memastikan kepatuhan hukum dan peningkatan kinerja K3 secara berkelanjutan.
                    </p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Persyaratan Sertifikasi ISO Akreditasi Internasional IACUS</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Akta Pendirian dan Akta Perubahan</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Pengesahan dari Kemenhukam</div></li>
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

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Paket Bundling Akreditasi Internasional IACUS</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Bundling (ISO 9001 + 45001 + 14001)</div>
                            <div class="price-value">Rp 15.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

            </div>

            <div>@include('layanan._sidebar', ['data' => ['title' => $bundle['judul']]])</div>
        </div>
    </div>
</section>

<style>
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