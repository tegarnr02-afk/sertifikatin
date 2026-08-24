@extends('layouts.app')
@section('title', $data['title'] . ' | Sertifikatin')

@section('content')
@include('layanan._layout', ['data' => $data])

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
                    </ul>
                </div>
                
                 {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Pengisian aplikasi Sistem Informasi Manajemen Pencatatan Konstruksi (SIMPK) melibatkan beberapa langkah,
                        termasuk pendaftaran akun, pengisian data instansi, dan proses validasi. SIMPK adalah sistem informasi
                        yang digunakan untuk mencatat Sumber Daya Material Konstruksi (SDMK) dan Sumber Daya Peralatan Konstruksi (SDPK).
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pengurusan SIMPK</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 100.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pengurusan {{ $data['breadcrumb'] }}?</div>
                            <div class="faq-a">Durasi proses bervariasi tergantung kelengkapan dokumen dan antrean di instansi terkait. Konsultasikan dengan tim kami untuk estimasi yang lebih akurat.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah layanan ini berlaku untuk semua jenis usaha?</div>
                            <div class="faq-a">Persyaratan dapat berbeda tergantung jenis dan skala usaha. Tim kami akan menginformasikan persyaratan yang berlaku untuk usaha Anda setelah konsultasi awal.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah bisa diurus dari luar kota?</div>
                            <div class="faq-a">Ya, kami melayani dari seluruh Indonesia. Proses dapat dilakukan secara online dan dokumen dapat dikirim via kurir terpercaya.</div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- akhir kolom kiri --}}

            {{-- Sidebar --}}
            <div>@include('layanan._sidebar', ['data' => $data])</div>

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
</style>

@endsection