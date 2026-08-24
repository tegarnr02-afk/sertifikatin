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
                        <li>Proses cepat</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Sertifikat Kompetensi Penanggung Jawab Higiene Sanitasi Pangan menunjukkan bahwa seseorang memiliki
                        kompetensi untuk mengelola dan memastikan program higiene sanitasi pangan diterapkan sesuai standar,
                        khususnya di hotel, restoran, dan bisnis makanan lainnya. Sertifikasi kompetensi ini menunjukkan bahwa
                        Penanggung Jawab memiliki kompetensi dalam memastikan penerapan program prasyarat dasar keamanan pangan
                        berdasarkan persyaratan higiene sanitasi pangan yang ditetapkan oleh Kementerian Kesehatan Republik Indonesia.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Sertifikasi HSP</h2>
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
.price-desc { font-weight: 400; font-size: 12px; color: #9CA3AF; }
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