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
                        <li>Laporan LKPM</li>
                    </ul>
                </div>
                
                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        LKPM (Laporan Kegiatan Penanaman Modal) adalah laporan mengenai perkembangan realisasi Penanaman Modal
                        dan permasalahan yang dihadapi Pelaku Usaha yang wajib dibuat dan disampaikan secara berkala.
                    </p>

                    <h3 class="sub-title">Siapa yang Wajib Lapor LKPM?</h3>
                    <ul class="check-list">
                        <li>Skala usaha kecil: investasi usaha Rp 1 Miliar – Rp 5 Miliar</li>
                        <li>Skala usaha menengah: investasi Rp 5 Miliar – Rp 10 Miliar</li>
                        <li>Skala usaha besar: investasi di atas Rp 10 Miliar</li>
                    </ul>

                    <h3 class="sub-title">Kapan Melaporkan LKPM?</h3>
                    <p class="desc-text">
                        Pelaku usaha dengan skala <strong>kecil</strong> wajib melapor <strong>6 bulan sekali</strong>.
                        Pelaku usaha dengan skala <strong>menengah dan besar</strong> wajib melapor <strong>3 bulan sekali</strong>.
                    </p>

                    <h3 class="sub-title">Proses Pembuatan LKPM</h3>
                    <p class="desc-text">
                        Proses lapor LKPM kurang lebih <strong>1–3 hari</strong> sejak data yang dikirimkan lengkap.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pelaporan LKPM</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div>
                                <div class="price-label">Usaha Mikro – Kecil</div>
                                <div class="price-desc">1–5 KBLI. Di atas 5 KBLI: +Rp 150.000/KBLI</div>
                            </div>
                            <div class="price-value">Rp 2.500.000</div>
                        </div>
                        <div class="price-item ">
                            <div>
                                <div class="price-label">Usaha Menengah – Besar</div>
                                <div class="price-desc">1–5 KBLI. Di atas 5 KBLI: +Rp 250.000/KBLI</div>
                            </div>
                            <div class="price-value">Rp 3.500.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga adalah untuk jasa lapor LKPM untuk 1–5 KBLI. Syarat dan ketentuan berlaku.</p>
                </div>


                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ul class="check-list">
                        <li>NIB Perusahaan</li>
                        <li>Hak akses akun OSS</li>
                        <li>KTP dan NPWP Direktur</li>
                        <li>Nomor telepon dan email Direktur</li>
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