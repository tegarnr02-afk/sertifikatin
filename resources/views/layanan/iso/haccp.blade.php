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
                        <li>Sertifikat HACCP</li>
                        <li>Proses Cepat</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7">
                        HACCP adalah singkatan dari <strong>Hazard Analysis and Critical Control Point</strong>, yang merupakan sistem manajemen risiko berbasis sains untuk mengidentifikasi, mengevaluasi, dan mengendalikan bahaya keamanan pangan. Sistem ini bersifat sistematis dan preventif, berfokus pada pencegahan masalah keamanan pangan di setiap tahap produksi, dari bahan baku hingga produk akhir, dengan menerapkan tujuh prinsip utamanya.
                    </p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Persyaratan</h2>
                    <ul class="check-list">
                        <li>Akte beserta SK yayasan/perusahaan pengampu Dapur MBG</li>
                        <li>NIB &amp; NPWP Yayasan/perusahaan</li>
                        <li>KTP penanggungjawab yayasan/perusahaan</li>
                        <li>SK Pengesahan Dapur SPPG (apabila ada)</li>
                        <li>Dokumen Manual/SOP yang dimiliki</li>
                        <li>Foto-foto tampak depan &amp; sarana prasarana yang dimiliki</li>
                    </ul>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Sertifikasi HACCP</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 7.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

            </div>
            <div>@include('layanan._sidebar', ['data' => $data])</div>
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