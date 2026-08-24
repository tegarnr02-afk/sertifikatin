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
                        <li>Laporan Akuntan Publik</li>
                    </ul>

                    <h3 class="bonus-title"><i class="fas fa-star"></i> Bonus</h3>
                    <ul class="check-list">
                        <li>Voucher Rp 500.000 (perijinan lanjutan)*</li>
                    </ul>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:12px">* Syarat dan Ketentuan berlaku</p>
                </div>
                
                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Akuntan Publik adalah seseorang yang telah memperoleh izin dari Menteri Keuangan untuk memberikan jasa
                        audit, pemeriksaan dan konsultasi di bidang akuntansi sebagaimana diatur dalam Undang-Undang Nomor 5
                        Tahun 2011 tentang Akuntan Publik.
                    </p>

                    <h3 class="sub-title">Jasa Profesional Akuntan Publik</h3>
                    <ul class="check-list">
                        <li>Jasa audit atas informasi keuangan historis</li>
                        <li>Jasa review atas informasi keuangan historis</li>
                        <li>Jasa konsultasi pajak</li>
                        <li>Jasa akuntansi</li>
                    </ul>
                    <p class="desc-text" style="margin-top:10px;">
                        Selain jasa profesional di atas, Akuntan Publik dapat memberikan jasa lainnya yang berkaitan dengan
                        akuntansi, keuangan, dan manajemen sesuai dengan ketentuan peraturan perundang-undangan.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Kategori Laporan Audit Keuangan Akuntan Publik</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div class="price-label">25 Juta – 5 Miliar</div>
                            <div class="price-value">Rp 21.000.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">5 Miliar – 10 Miliar</div>
                            <div class="price-value">Rp 26.000.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">10 Miliar – 20 Miliar</div>
                            <div class="price-value">Rp 31.000.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">20 Miliar – 30 Miliar</div>
                            <div class="price-value">Rp 41.000.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">30 Miliar – 50 Miliar</div>
                            <div class="price-value">Rp 61.000.000</div>
                        </div>
                        <div class="price-item ">
                            <div class="price-label">50 Miliar – 100 Miliar</div>
                            <div class="price-value">Rp 101.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Syarat dan ketentuan berlaku.</p>
                </div>


                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ul class="check-list">
                        <li>Akta pendirian, perubahan dan risalah RUPS beserta SK Kemenkumham</li>
                        <li>NIB, NPWP, SITU / Keterangan Domisili</li>
                        <li>Rekening koran dan rekondisi Bank (per 1 Januari – 31 Desember)</li>
                        <li>Daftar Piutang Usaha</li>
                        <li>Rincian Persediaan</li>
                        <li>Daftar aset tetap dan penyusutan</li>
                        <li>Daftar hutang usaha</li>
                        <li>Pos-pos laba rugi</li>
                        <li>Buku besar (GL)</li>
                        <li>Laporan Keuangan akuntan publik (2 tahun sebelumnya)</li>
                        <li>Laporan SPT Tahunan 2 tahun terakhir (beserta lampiran yang dilaporkan ke kantor pajak)</li>
                    </ul>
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