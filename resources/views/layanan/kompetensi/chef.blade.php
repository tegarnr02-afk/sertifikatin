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
                        <li>Sertifikat Kompetensi BNSP</li>
                        <li>Sertifikat Pelatihan</li>
                        <li>Proses Cepat</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Sertifikat chef untuk program MBG (Makan Bergizi Gratis) adalah sertifikat kompetensi chef yang wajib
                        dimiliki untuk memastikan standar keamanan pangan dan nutrisi terpenuhi. Sertifikat ini dapat diperoleh
                        melalui uji kompetensi yang diselenggarakan oleh lembaga yang terakreditasi, seperti BNSP (Badan Nasional
                        Sertifikasi Profesi), dan ada berbagai jenjang sertifikasi yang tersedia, misalnya Demi Chef atau
                        Executive Chef.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Sertifikasi Chef</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 4.500.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-clipboard-list"></i> Persyaratan Peserta</h2>
                    <div class="req-list">
                        <div class="req-item">
                            <div class="req-num">1</div>
                            <div class="req-text">Ijazah pendidikan terakhir</div>
                        </div>
                        <div class="req-item">
                            <div class="req-num">2</div>
                            <div class="req-text">KTP (Kartu Tanda Penduduk) yang masih berlaku</div>
                        </div>
                        <div class="req-item">
                            <div class="req-num">3</div>
                            <div class="req-text">Memiliki pengalaman sebagai <strong>Food &amp; Beverage Manager / Outlet Manager</strong> atau fungsi lain yang setara minimal <strong>1 (satu) tahun</strong></div>
                        </div>
                        <div class="req-item">
                            <div class="req-num">4</div>
                            <div class="req-text">Mengikuti pelatihan teknis <strong>Penanggung Jawab / Pengelola Higiene Sanitasi</strong> atau Pelatihan Sistem Manajemen Keamanan Pangan</div>
                        </div>
                    </div>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama masa berlaku sertifikat kompetensi?</div>
                            <div class="faq-a">Sertifikat kompetensi BNSP umumnya berlaku selama 3 tahun dan dapat diperpanjang melalui proses resertifikasi.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah sertifikat ini diakui secara nasional?</div>
                            <div class="faq-a">Ya, sertifikat kompetensi yang diterbitkan BNSP diakui secara nasional dan beberapa di antaranya juga diakui di tingkat ASEAN melalui perjanjian Mutual Recognition Arrangement (MRA).</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Bagaimana jika tidak lulus asesmen?</div>
                            <div class="faq-a">Peserta yang belum kompeten (BK) dapat mengajukan asesmen ulang setelah mempersiapkan diri. Kami memberikan bimbingan persiapan asesmen untuk memaksimalkan peluang kelulusan.</div>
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
.price-value { font-weight: 700; font-size: 15px; color: #880f06; }

/* Requirements list */
.req-list { display: flex; flex-direction: column; gap: 10px; }
.req-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 14px;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    background: #FAFAFA;
}
.req-num {
    flex-shrink: 0;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #1E3A5F;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}
.req-text {
    font-size: 13.5px;
    color: #374151;
    line-height: 1.6;
}
.req-text strong { color: #1E3A5F; }
</style>

@endsection