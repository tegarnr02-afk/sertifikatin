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
                        <li>Dokumen P2K3</li>
                    </ul>
                </div>
                
                
                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        P2K3 adalah singkatan dari Panitia Pembina Keselamatan dan Kesehatan Kerja, yaitu sebuah badan yang
                        dibentuk di tempat kerja untuk membantu perusahaan menerapkan program keselamatan dan kesehatan kerja (K3).
                        P2K3 berperan sebagai wadah kerja sama antara pengusaha dan pekerja dalam mengembangkan pemahaman dan
                        partisipasi efektif untuk menciptakan lingkungan kerja yang aman dan sehat.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pembentukan P2K3</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 5.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan --}}
<div class="card-section">
    <h2 class="section-title"><i class="fas fa-folder-open"></i> Dokumen Persyaratan</h2>
    <div class="doc-list">
        <div class="doc-item">
            <div class="doc-name"><i class="fas fa-check-circle"></i> Surat Permohonan Pengesahan</div>
            <div class="doc-desc">Surat permohonan resmi dari perusahaan untuk pengesahan P2K3.</div>
        </div>
        <div class="doc-item">
            <div class="doc-name"><i class="fas fa-check-circle"></i> Struktur Organisasi dan Susunan Pengurus</div>
            <div class="doc-desc">Gambaran struktur organisasi P2K3 yang diajukan perusahaan.</div>
        </div>
        <div class="doc-item">
            <div class="doc-name"><i class="fas fa-check-circle"></i> Surat Keputusan (SK)</div>
            <div class="doc-desc">SK yang menetapkan pembentukan tim P2K3, mencakup nama tim, anggota, serta tujuan dan tugasnya.</div>
        </div>
        <div class="doc-item">
            <div class="doc-name"><i class="fas fa-check-circle"></i> Sertifikat dan SKP Ahli K3 Umum</div>
            <div class="doc-desc">Sertifikat dan Surat Keterangan Penunjukan (SKP) yang sah untuk sekretaris P2K3.</div>
        </div>
        <div class="doc-item">
            <div class="doc-name"><i class="fas fa-check-circle"></i> Fotocopy Wajib Lapor Ketenagakerjaan</div>
            <div class="doc-desc">Dokumen pelaporan ketenagakerjaan perusahaan.</div>
        </div>
        <div class="doc-item">
            <div class="doc-name"><i class="fas fa-check-circle"></i> SK P2K3 Sebelumnya</div>
            <div class="doc-desc">Jika merupakan pembaruan, SK P2K3 sebelumnya perlu dilampirkan.</div>
        </div>
    </div>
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

.doc-list { display: flex; flex-direction: column; gap: 0; }
.doc-item {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    align-items: start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #F3F4F6;
}
.doc-item:last-child { border-bottom: none; }
.doc-name {
    font-weight: 600;
    font-size: 13.5px;
    color: #1E3A5F;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}
.doc-name i { color: #22C55E; margin-top: 3px; flex-shrink: 0; }
.doc-desc {
    font-size: 13px;
    color: #6B7280;
    line-height: 1.6;
}
</style>

@endsection