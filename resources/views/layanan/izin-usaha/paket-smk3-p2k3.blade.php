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
                        <li>Kunjungan Audit SMK3</li>
                        <li>Surat Keterangan Lembaga Audit</li>
                        <li>Surat Keterangan Audit Kemnaker</li>
                        <li>Audit Report SMK3</li>
                        <li>Sertifikat SMK3</li>
                        <li>Bendera SMK3 <span class="benefit-note">*</span></li>
                        <li>Dokumen P2K3</li>
                        <li>Sertifikat Calon Ahli K3 Umum KEMNAKER RI</li>
                        <li>Surat Keputusan Penunjukan (SKP) AK3U KEMNAKER RI <span class="benefit-note">*</span></li>
                        <li>Kartu Tanda Kewenangan (Lisensi) AK3U KEMNAKER RI <span class="benefit-note">*</span></li>
                        <li>Dokumentasi Pelatihan</li>
                        <li>Modul dan Materi</li>
                    </ul>

                    <div class="free-akomodasi-box">
                        <div class="free-akomodasi-title"><i class="fas fa-star"></i> Free Biaya Akomodasi Kunjungan Audit</div>
                        <ul class="akomodasi-list">
                            <li><i class="fas fa-map-marker-alt"></i> Wilayah Jabodetabek dan sekitarnya</li>
                            <li><i class="fas fa-map-marker-alt"></i> Wilayah Kota Surabaya dan sekitarnya</li>
                            <li><i class="fas fa-map-marker-alt"></i> Wilayah Kota Bandung dan sekitarnya</li>
                            <li><i class="fas fa-map-marker-alt"></i> Wilayah Kota Semarang dan sekitarnya</li>
                            <li><i class="fas fa-map-marker-alt"></i> Wilayah Kota Palembang dan sekitarnya</li>
                        </ul>
                    </div>
                </div>

                {{-- Deskripsi Produk SMK3 --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>

                    <h3 class="sub-section-title">SMK3</h3>
                    <p class="desc-text">
                        SMK3 adalah Sistem Manajemen Keselamatan dan Kesehatan Kerja, yaitu bagian dari sistem manajemen
                        perusahaan yang bertujuan mengendalikan risiko kerja agar menciptakan tempat kerja yang aman,
                        efisien, dan produktif. Penerapan SMK3 diwajibkan bagi perusahaan dengan minimal 100 karyawan
                        atau memiliki potensi bahaya tinggi.
                    </p>

                    <h3 class="sub-section-title" style="margin-top:18px">P2K3</h3>
                    <p class="desc-text">
                        P2K3 adalah singkatan dari Panitia Pembina Keselamatan dan Kesehatan Kerja, yaitu sebuah badan yang
                        dibentuk di tempat kerja untuk membantu perusahaan menerapkan program keselamatan dan kesehatan kerja (K3).
                        P2K3 berperan sebagai wadah kerja sama antara pengusaha dan pekerja dalam mengembangkan pemahaman dan
                        partisipasi efektif untuk menciptakan lingkungan kerja yang aman dan sehat.
                    </p>

                    <h3 class="sub-section-title" style="margin-top:18px">Ahli K3 Umum (AK3U)</h3>
                    <p class="desc-text">
                        Ahli K3 Umum (AK3U) adalah tenaga teknis berkeahlian khusus yang membantu pemerintah dalam mengawasi
                        penerapan Keselamatan dan Kesehatan Kerja (K3) di tempat kerja sesuai peraturan perundang-undangan.
                        Pelatihan AK3U diselenggarakan oleh Kementerian Ketenagakerjaan (Kemnaker) RI dan bertujuan untuk
                        membekali peserta dengan pengetahuan dan keterampilan dalam penerapan K3.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Paket Audit SMK3 &amp; Kunjungan</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div>
                                <div class="price-label">64 Kriteria <span class="price-badge">Awal</span></div>
                                <div class="price-desc">Belum termasuk akomodasi kunjungan audit</div>
                            </div>
                            <div class="price-value">Rp 23.500.000</div>
                        </div>
                        <div class="price-item ">
                            <div>
                                <div class="price-label">122 Kriteria <span class="price-badge">Transisi</span></div>
                                <div class="price-desc">Belum termasuk akomodasi kunjungan audit</div>
                            </div>
                            <div class="price-value">Rp 26.000.000</div>
                        </div>
                        <div class="price-item">
                            <div>
                                <div class="price-label">166 Kriteria <span class="price-badge">Lanjutan</span></div>
                                <div class="price-desc">Belum termasuk akomodasi kunjungan audit</div>
                            </div>
                            <div class="price-value">Rp 28.500.000</div>
                        </div>
                    </div>
        
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan SMK3 --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan SMK3</h2>
                    <div class="doc-list">
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Akta Pendirian beserta SK Kemenkumham</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Akta Perubahan beserta SK Kemenkumham</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> NIB RBA</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> NPWP</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Domisili / SITU</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Sertifikat BPJS Ketenagakerjaan Perusahaan</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Bukti Bayar BPJS Kesehatan Perusahaan</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Wajib Lapor Ketenagakerjaan Perusahaan (WLKP)</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Struktur Perusahaan lengkap dengan nama karyawan</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Pelaporan Kecelakaan Kerja (KK) dan/atau Penyakit Akibat Kerja (PAK)</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Medical Check Up Direktur dan Karyawan</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Sertifikat Ahli K3 Umum dan SKP Kemnaker</div></div>
                        <div class="doc-item doc-item--single" style="border-bottom:none"><div class="doc-name"><i class="fas fa-check-circle"></i> P2K3 yang diterbitkan oleh Disnaker Provinsi / Kabupaten / Kota setempat</div></div>
                    </div>
                </div>

                {{-- Persyaratan P2K3 --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Dokumen Persyaratan P2K3</h2>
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

                {{-- Persyaratan AK3U --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen Ahli K3 Umum (AK3U)</h2>
                    <div class="doc-list">
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Scan Ijazah Minimal D3/S1</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Curriculum Vitae / CV</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Scan KTP</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Pas Foto (Background Merah)</div></div>
                        <div class="doc-item doc-item--single"><div class="doc-name"><i class="fas fa-check-circle"></i> Surat Keterangan Kerja (Bagi Utusan Perusahaan)</div></div>
                        <div class="doc-item doc-item--single" style="border-bottom:none"><div class="doc-name"><i class="fas fa-check-circle"></i> Mengisi Pakta Integritas</div></div>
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

/* Sub-section title */
.sub-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E3A5F;
    margin-bottom: 8px;
    padding-bottom: 6px;
    border-bottom: 2px solid #F3F4F6;
}

/* Benefit note asterisk */
.benefit-note {
    color: #880f06;
    font-weight: 700;
    margin-left: 2px;
}

/* Free Akomodasi Box */
.free-akomodasi-box {
    margin-top: 16px;
    background: linear-gradient(135deg, #FFF5F5 0%, #FFF9F0 100%);
    border: 1px solid #FBBF24;
    border-radius: 10px;
    padding: 14px 16px;
}
.free-akomodasi-title {
    font-weight: 700;
    font-size: 13.5px;
    color: #B45309;
    margin-bottom: 10px;
}
.free-akomodasi-title i {
    color: #F59E0B;
    margin-right: 6px;
}
.akomodasi-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.akomodasi-list li {
    font-size: 13px;
    color: #78350F;
    display: flex;
    align-items: center;
    gap: 8px;
}
.akomodasi-list li i {
    color: #F59E0B;
    font-size: 11px;
    flex-shrink: 0;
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
.price-badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 600;
    background: #EEF2FF;
    color: #4338CA;
    border-radius: 4px;
    padding: 1px 7px;
    margin-left: 6px;
    vertical-align: middle;
}
.price-desc { font-weight: 400; font-size: 12px; color: #9CA3AF; margin-top: 2px; }
.price-value { font-weight: 700; font-size: 15px; color: #880f06; white-space: nowrap; }

/* Doc list */
.doc-list { display: flex; flex-direction: column; gap: 0; }
.doc-item {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    align-items: start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #F3F4F6;
}
.doc-item.doc-item--single {
    display: flex;
    grid-template-columns: unset;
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