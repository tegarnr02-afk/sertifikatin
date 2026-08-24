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
                        <li>Sertifikat ISO 45001, ISO 22000, HACCP</li>
                        <li>Proses cepat</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>

                    <h3 class="sub-section-title">ISO 45001</h3>
                    <p class="desc-text">
                        ISO 45001 adalah standar internasional untuk sistem manajemen kesehatan dan keselamatan kerja (K3)
                        yang memberikan kerangka kerja bagi organisasi untuk menciptakan lingkungan kerja yang aman, sehat,
                        dan mengurangi risiko kecelakaan. Standar ini bertujuan untuk melindungi pekerja dari cedera dan
                        penyakit akibat kerja, serta memastikan kepatuhan hukum dan peningkatan kinerja K3 secara berkelanjutan.
                    </p>

                    <h3 class="sub-section-title" style="margin-top:16px">ISO 22000</h3>
                    <p class="desc-text">
                        ISO 22000 adalah standar internasional untuk sistem manajemen keamanan pangan yang berlaku untuk
                        organisasi mana pun dalam rantai pasokan makanan, seperti produsen, distributor, dan penyedia layanan.
                        Standar ini membantu perusahaan mengendalikan bahaya keamanan pangan dan memastikan produk makanan
                        aman bagi konsumen, serta dapat diintegrasikan dengan sistem manajemen lain.
                    </p>

                    <h3 class="sub-section-title" style="margin-top:16px">HACCP</h3>
                    <p class="desc-text">
                        HACCP adalah singkatan dari Hazard Analysis and Critical Control Point, yaitu sistem manajemen risiko
                        berbasis sains untuk mengidentifikasi, mengevaluasi, dan mengendalikan bahaya keamanan pangan. Sistem
                        ini bersifat sistematis dan preventif, berfokus pada pencegahan masalah keamanan pangan di setiap
                        tahap produksi — dari bahan baku hingga produk akhir — dengan menerapkan tujuh prinsip utamanya.
                    </p>
                </div>


                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Paket ISO + HACCP</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Bundling</div>
                            <div class="price-value">Rp 15.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ul class="check-list">
                        <li>Akta beserta SK Yayasan/Perusahaan pengampu Dapur MBG</li>
                        <li>NIB &amp; NPWP Yayasan/Perusahaan</li>
                        <li>KTP Penanggung Jawab Yayasan/Perusahaan</li>
                        <li>SK Pengesahan Dapur SPPG (apabila ada)</li>
                        <li>Dokumen Manual/SOP yang dimiliki</li>
                        <li>Foto-foto tampak depan &amp; sarana prasarana yang dimiliki</li>
                    </ul>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses paket sertifikasi ini?</div>
                            <div class="faq-a">Proses paket ini umumnya membutuhkan waktu 3 - 5 hari kerja tergantung kesiapan dan kompleksitas proses produksi perusahaan.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah paket ini wajib bagi industri pangan?</div>
                            <div class="faq-a">Meskipun tidak semua bersifat wajib secara hukum, kombinasi ketiga sertifikasi ini semakin menjadi persyaratan buyer dan retailer nasional maupun internasional untuk produk pangan.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah bisa mendaftar hanya sebagian sertifikasi?</div>
                            <div class="faq-a">Ya, kami juga melayani sertifikasi secara terpisah. Namun paket bundling memberikan efisiensi biaya dan waktu yang signifikan.</div>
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

/* Sub-section title */
.sub-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E3A5F;
    margin-bottom: 8px;
    padding-bottom: 6px;
    border-bottom: 2px solid #F3F4F6;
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
</style>

@endsection