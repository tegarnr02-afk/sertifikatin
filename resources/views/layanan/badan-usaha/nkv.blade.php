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
                        <li>Sertifikat NKV</li>
                        <li>Proses Cepat</li>
                    </ul>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Sertifikasi NKV</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 6.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Nomor Kontrol Veteriner (NKV) adalah sertifikat yang diberikan kepada unit usaha pangan asal hewan yang
                        telah memenuhi persyaratan higiene dan sanitasi. Sertifikat ini dikeluarkan oleh Dinas Pertanian dan
                        Ketahanan Pangan (Distanpang) setempat.
                    </p>
                </div>

                {{-- Persyaratan Administrasi --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Administrasi</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">a</div><div class="step-text">Memiliki Kartu Tanda Penduduk / Akte Pendirian</div></li>
                        <li class="step-item"><div class="step-num">b</div><div class="step-text">Memiliki Surat Keterangan Domisili</div></li>
                        <li class="step-item"><div class="step-num">c</div><div class="step-text">Memiliki Surat Izin Usaha Perdagangan (SIUP)</div></li>
                        <li class="step-item"><div class="step-num">d</div><div class="step-text">Memiliki Nomor Pokok Wajib Pajak (NPWP)</div></li>
                        <li class="step-item"><div class="step-num">e</div><div class="step-text">Memiliki Surat Izin HO (Hinder Ordonnantie)</div></li>
                        <li class="step-item"><div class="step-num">f</div><div class="step-text">Mengajukan permohonan kepada Kepala Dinas Provinsi dengan tembusan kepada Direktur Jenderal Peternakan, melampirkan persyaratan administrasi dan teknis serta surat rekomendasi dari Kepala Dinas yang membidangi fungsi peternakan dan kesehatan masyarakat veteriner di kab/kota.</div></li>
                    </ol>
                </div>

                {{-- Persyaratan Teknis --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Persyaratan Teknis</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">a</div><div class="step-text">Memiliki dokumen Upaya Pengolahan Lingkungan (UKL) / Upaya Pengendalian Lingkungan (UPL) yang khusus disyaratkan bagi unit usaha RPH, RPU, dan Unit Pengolahan Pangan Asal Hewan.</div></li>
                        <li class="step-item"><div class="step-num">b</div><div class="step-text">Memiliki bangunan, prasarana, dan sarana usaha yang memenuhi persyaratan teknis higiene-sanitasi.</div></li>
                        <li class="step-item"><div class="step-num">c</div><div class="step-text">Memiliki tenaga kerja teknis dan atau penanggung jawab teknis yang mempunyai keahlian/keterampilan di bidang Kesehatan Masyarakat Veteriner.</div></li>
                        <li class="step-item"><div class="step-num">d</div><div class="step-text">Menerapkan proses penanganan dan atau pengolahan yang higienis (Good Hygienic Practices).</div></li>
                        <li class="step-item"><div class="step-num">e</div><div class="step-text">Menerapkan cara budidaya unggas petelur yang baik (Good Farming Practices).</div></li>
                        <li class="step-item"><div class="step-num">f</div><div class="step-text">Untuk Rumah Pemotongan Hewan, Rumah Pemotongan Unggas, dan Rumah Pemotongan Babi yang akan melakukan kegiatan pengeluaran daging dan atau produk olahan wajib memenuhi persyaratan teknis sesuai ketentuan SNI RPH (SNI 01-6159-1999) dan SNI RPU (SNI 01-6160-1999).</div></li>
                    </ol>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pengurusan {{ $data['breadcrumb'] }}?</div>
                            <div class="faq-a">Durasi proses bervariasi tergantung jenis layanan dan kelengkapan dokumen. Konsultasikan dengan tim kami untuk estimasi waktu yang lebih akurat.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah layanan ini bisa diurus dari seluruh Indonesia?</div>
                            <div class="faq-a">Ya, kami melayani pengurusan dari seluruh Indonesia secara online. Tim kami berpengalaman dalam mengurus berbagai izin dan sertifikasi di berbagai daerah.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah ada garansi keberhasilan pengurusan?</div>
                            <div class="faq-a">Kami berkomitmen memberikan layanan terbaik dan pendampingan penuh. Tim kami berpengalaman dan memahami persyaratan serta prosedur yang berlaku.</div>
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