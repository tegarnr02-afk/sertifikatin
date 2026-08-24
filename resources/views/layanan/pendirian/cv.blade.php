@extends('layouts.app')
@section('title', $data['title'] . ' | Perijinan Indonesia')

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
                        <li>Pengecekan Nama Badan Usaha</li>
                        <li>Akta Notaris</li>
                        <li>SKT KEMENKUMHAM</li>
                        <li>Akun OSS RBA</li>
                        <li>Pengurusan NIB</li>
                        <li>NPWP Perusahaan</li>
                    </ul>

                    <h3 class="bonus-title"><i class="fas fa-star"></i> Bonus</h3>
                    <ul class="check-list">
                        <li>Voucher Rp 500.000 (perijinan lanjutan)*</li>
                        <li>Desain Logo</li>
                        <li>Desain Kop Surat</li>
                        <li>Desain Stempel</li>
                    </ul>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:12px">* Syarat dan Ketentuan berlaku</p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pendirian CV</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 4.500.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Pendirian CV (Commanditaire Vennootschap) di Indonesia melibatkan beberapa langkah dan persyaratan.
                        Secara umum, pendirian CV melibatkan minimal dua orang, yaitu sekutu aktif dan sekutu pasif, yang membuat
                        akta pendirian di notaris, mendaftarkannya ke Kementerian Hukum dan HAM, serta mengurus Nomor Pokok
                        Wajib Pajak (NPWP) dan Nomor Induk Berusaha (NIB).
                    </p>

                    <h3 class="sub-title">Persyaratan Pendirian CV</h3>
                    <ul class="check-list">
                        <li>E-KTP dan KK (milik direktur, komisaris dan pemegang saham)</li>
                        <li>NPWP (milik direktur, komisaris dan pemegang saham)</li>
                        <li>Stempel Perusahaan</li>
                    </ul>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Apa perbedaan CV dan PT?</div>
                            <div class="faq-a">CV (Commanditaire Vennootschap) bukan badan hukum, sementara PT adalah badan hukum. CV memiliki sekutu aktif dan sekutu pasif, sedangkan PT memiliki pemegang saham. PT umumnya lebih dipercaya untuk proyek besar.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pendirian CV?</div>
                            <div class="faq-a">Proses pendirian CV lebih cepat dari PT, umumnya membutuhkan waktu 4 hari kerja tergantung kelengkapan dokumen yang diberikan.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah CV bisa dikonversi menjadi PT?</div>
                            <div class="faq-a">Ya, CV dapat diubah menjadi PT melalui proses pendirian PT baru. Aset dan kegiatan usaha CV dapat dialihkan ke PT yang baru didirikan.</div>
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
/* FAQ */
.faq-list { display: flex; flex-direction: column; gap: 14px; }
.faq-item { border: 1px solid #E5E7EB; border-radius: 8px; padding: 14px 16px; }
.faq-q { font-weight: 700; font-size: 14px; color: #1E3A5F; margin-bottom: 6px; }
.faq-a { font-size: 13.5px; color: #6B7280; line-height: 1.6; }

/* Bonus title */
.bonus-title {
    font-size: 15px;
    font-weight: 700;
    color: #1E3A5F;
    margin: 18px 0 10px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.bonus-title i { color: #F59E0B; }

/* Sub title */
.sub-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E3A5F;
    margin: 16px 0 10px;
}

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
</style>

@endsection