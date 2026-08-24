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
                        <li>Pengecekan Nama Koperasi</li>
                        <li>Akta Notaris</li>
                        <li>SK Kemenkumham</li>
                        <li>Akun OSS RBA</li>
                        <li>Pengurusan NIB</li>
                        <li>NPWP Koperasi</li>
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
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pendirian Koperasi</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 7.500.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Pendirian koperasi melibatkan beberapa tahapan penting, mulai dari persiapan hingga pengesahan badan hukum.
                        Koperasi didirikan untuk meningkatkan kesejahteraan anggota dan masyarakat, serta berperan dalam perekonomian nasional.
                    </p>

                    <h3 class="sub-title">Langkah-langkah Pendirian Koperasi</h3>
                    <ol class="step-list">
                        <li class="step-item">
                            <div class="step-num">1</div>
                            <div class="step-text"><strong>Rapat Persiapan</strong></div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">2</div>
                            <div class="step-text"><strong>Penyusunan Anggaran Dasar (AD) dan Anggaran Rumah Tangga (ART)</strong></div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">3</div>
                            <div class="step-text"><strong>Pembuatan Akta Pendirian</strong></div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">4</div>
                            <div class="step-text"><strong>Pengajuan Permohonan Pengesahan</strong></div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">5</div>
                            <div class="step-text"><strong>Penelitian dan Verifikasi</strong></div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">6</div>
                            <div class="step-text"><strong>Pengesahan</strong></div>
                        </li>
                    </ol>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa minimal anggota untuk mendirikan koperasi?</div>
                            <div class="faq-a">Koperasi primer minimal didirikan oleh 20 orang anggota, sedangkan koperasi sekunder minimal didirikan oleh 3 koperasi primer.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pendirian koperasi?</div>
                            <div class="faq-a">Proses pendirian koperasi umumnya membutuhkan waktu 21–35 hari kerja mulai dari rapat pembentukan hingga pengesahan oleh Dinas Koperasi.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah ada iuran wajib bagi anggota koperasi?</div>
                            <div class="faq-a">Ya, setiap anggota koperasi diwajibkan membayar simpanan pokok (sekali saat masuk) dan simpanan wajib (rutin setiap bulan) sesuai AD/ART koperasi.</div>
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