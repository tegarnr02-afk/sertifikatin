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
                    <h2 class="section-title"><i class="fas fa-star"></i> Benefit yang Didapat</h2>
                    <ul class="check-list">
                        <li>Free Konsultasi</li>
                        <li>Sertifikat SBUJK</li>
                    </ul>
                    <div style="margin-top:12px;padding:10px 14px;background:#FFF5F5;border-radius:8px;border:1px solid #f3c0bc;">
                        <p style="font-size:12px;color:#880f06;font-weight:700;margin-bottom:6px">🌟 Bonus</p>
                        <ul style="font-size:13px;color:#374151;padding-left:16px;margin:0;line-height:2">
                            <li>Free KTA Asosiasi <small style="color:#9CA3AF">(untuk Kualifikasi tertentu)</small></li>
                            <li>Free penginputan OSS – PB – UMKU – Portal Perijinan PU – LSBU – LPJK</li>
                            <li>Free penginputan pengalaman di aplikasi SIMPAN</li>
                            <li>Free penginputan peralatan di aplikasi SIMPK</li>
                            <li>Free voucher seminar PUB <small style="color:#9CA3AF">(untuk syarat perpanjangan SKK Konstruksi)</small></li>
                            <li>Free voucher pengurusan SKK Konstruksi</li>
                            <li>Free voucher pengurusan dokumen SMAP / Dokumen Pancek / Sertifikasi ISO 37001:2016</li>
                        </ul>
                    </div>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7">
                        Sertifikat Badan Usaha Jasa Konstruksi (SBUJK) adalah bukti pengakuan atas kemampuan dan kualifikasi badan usaha jasa konstruksi untuk melaksanakan pekerjaan konstruksi sesuai dengan klasifikasi dan subklasifikasi bidang usaha. SBUJK diterbitkan oleh Lembaga Sertifikasi Badan Usaha (LSBU) yang terakreditasi oleh LPJK, dan menjadi salah satu syarat perizinan berusaha di bidang jasa konstruksi.
                    </p>
                    <div style="margin-top:12px;">
                        <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-th-list" style="margin-right:6px;color:#880f06"></i>Klasifikasi SBUJK</p>
                        <ul style="font-size:13px;color:#374151;padding-left:16px;margin:0;line-height:1.8">
                            <li>Pekerjaan Konstruksi Terintegrasi <small style="color:#9CA3AF">*</small></li>
                        </ul>
                    </div>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Kualifikasi &amp; Harga SBUJK</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Kecil</div>
                            <div class="price-value">Rp 1.000.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div class="price-label">Menengah</div>
                            <div class="price-value">Rp 4.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div class="price-label">Besar PMDN</div>
                            <div class="price-value">Rp 10.000.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div class="price-label">Besar PMA / KP-BUJKA</div>
                            <div class="price-value">Rp 21.000.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div class="price-label">Spesialis PMDN</div>
                            <div class="price-value">Rp 10.000.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div class="price-label">Spesialis PMA / KP BUJKA</div>
                            <div class="price-value">Rp 21.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan Administratif --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Administratif</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Akta pendirian perusahaan dan perubahannya (jika ada)</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">SK Kemenkumham</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">NPWP Badan Usaha</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">NIB</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">KTP dan NPWP Direksi dan Komisaris</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Pas Photo PJBU / Direktur Utama</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">Kartu Tanda Anggota (KTA)</div></li>
                        <li class="step-item"><div class="step-num">8</div><div class="step-text">Dokumen SMAP / PANCEK / Sertifikat ISO 37001 <small style="color:#9CA3AF">(untuk perpanjangan)</small></div></li>
                    </ol>
                </div>

                {{-- Persyaratan Tenaga Kerja --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-users"></i> Persyaratan Data Tenaga Kerja Konstruksi</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">SKK Konstruksi</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">KTP</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">NPWP</div></li>
                    </ol>
                </div>

                {{-- Persyaratan Keuangan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-file-invoice-dollar"></i> Persyaratan Data Keuangan</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Neraca Keuangan Badan Usaha <small style="color:#9CA3AF">(kualifikasi kecil)</small></div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Audit Akuntan Publik 2 tahun terakhir <small style="color:#9CA3AF">(kualifikasi menengah, spesialis, besar)</small></div></li>
                    </ol>
                </div>

                {{-- Persyaratan Peralatan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tools"></i> Persyaratan Data Peralatan</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Hasil Evaluasi Pemeriksaan dan Pengujian</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Surat Pernyataan Kelayakan / Laik Pakai dari Badan Usaha</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Foto Alat</div></li>
                    </ol>
                </div>

                {{-- Persyaratan Pengalaman --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-briefcase"></i> Persyaratan Pengalaman</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">SPK / Kontrak Pekerjaan</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Berita Acara Serah Terima (PHO)</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Faktur Pajak Pekerjaan</div></li>
                    </ol>
                </div>

                {{-- Alur Proses --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Alur Proses SBUJK</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Pendaftaran</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Pembayaran Biaya Sertifikasi</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Verifikasi dan Penilaian Kualifikasi</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">Penerbitan SBUJK</div></li>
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

            <div>@include('layanan._sidebar', ['data' => $data])</div>
        </div>
    </div>
</section>

<style>
.faq-list { display: flex; flex-direction: column; gap: 14px; }
.faq-item { border: 1px solid #E5E7EB; border-radius: 8px; padding: 14px 16px; }
.faq-q { font-weight: 700; font-size: 14px; color: #1E3A5F; margin-bottom: 6px; }
.faq-a { font-size: 13.5px; color: #6B7280; line-height: 1.6; }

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