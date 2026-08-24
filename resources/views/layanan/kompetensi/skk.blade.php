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
                        <li>Sertifikat SKK Konstruksi BNSP-LPJK</li>
                        <li>Dokumentasi</li>
                    </ul>

                    <div class="bonus-box">
                        <div class="bonus-title"><i class="fas fa-star"></i> Bonus</div>
                        <ul class="bonus-list">
                            <li><i class="fas fa-check-circle"></i> Free KTA Asosiasi Profesi</li>
                            <li><i class="fas fa-check-circle"></i> Free voucher seminar PKB (untuk syarat perpanjangan SKK Konstruksi)</li>
                        </ul>
                    </div>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        SKK Konstruksi adalah singkatan dari Sertifikat Kompetensi Kerja Konstruksi. Sertifikat ini merupakan
                        bukti pengakuan atas kompetensi dan kemampuan tenaga kerja di bidang konstruksi yang diperoleh melalui
                        proses sertifikasi dan uji kompetensi. SKK Konstruksi diterbitkan oleh Lembaga Sertifikasi Profesi (LSP)
                        yang terlisensi oleh BNSP dan diawasi oleh LPJK.
                    </p>

                    <h3 class="sub-section-title" style="margin-top:16px">Jenjang Kualifikasi SKK</h3>
                    <div class="jenjang-grid">
                        <div class="jenjang-item">
                            <div class="jenjang-badge operator">Jenjang 1–3</div>
                            <div class="jenjang-label">Operator</div>
                        </div>
                        <div class="jenjang-item">
                            <div class="jenjang-badge teknisi">Jenjang 4–6</div>
                            <div class="jenjang-label">Teknisi / Analis</div>
                        </div>
                        <div class="jenjang-item">
                            <div class="jenjang-badge ahli">Jenjang 7–9</div>
                            <div class="jenjang-label">Ahli</div>
                        </div>
                    </div>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Biaya Sertifikasi SKK Konstruksi</h2>
                    <div class="price-list">
                        <div class="price-item ">
                            <div><div class="price-label">Jenjang 9</div><div class="price-badge-tag">Ahli</div></div>
                            <div class="price-value">Rp 4.500.000</div>
                        </div>
                        <div class="price-item ">
                            <div><div class="price-label">Jenjang 8</div><div class="price-badge-tag">Ahli</div></div>
                            <div class="price-value">Rp 3.500.000</div>
                        </div>
                        <div class="price-item ">
                            <div><div class="price-label">Jenjang 7</div><div class="price-badge-tag">Ahli</div></div>
                            <div class="price-value">Rp 2.500.000</div>
                        </div>
                        <div class="price-item">
                            <div><div class="price-label">Jenjang 7 <span class="fresh-badge">Fresh Graduate</span></div></div>
                            <div class="price-value">Rp 1.700.000</div>
                        </div>
                        <div class="price-item">
                            <div><div class="price-label">Jenjang 6</div><div class="price-badge-tag teknisi-tag">Teknisi / Analis</div></div>
                            <div class="price-value">Rp 2.000.000</div>
                        </div>
                        <div class="price-item">
                            <div><div class="price-label">Jenjang 5</div><div class="price-badge-tag teknisi-tag">Teknisi / Analis</div></div>
                            <div class="price-value">Rp 1.900.000</div>
                        </div>
                        <div class="price-item">
                            <div><div class="price-label">Jenjang 4</div><div class="price-badge-tag teknisi-tag">Teknisi / Analis</div></div>
                            <div class="price-value">Rp 1.800.000</div>
                        </div>
                        <div class="price-item">
                            <div><div class="price-label">Jenjang 3</div><div class="price-badge-tag operator-tag">Operator</div></div>
                            <div class="price-value">Rp 1.700.000</div>
                        </div>
                        <div class="price-item">
                            <div><div class="price-label">Jenjang 2</div><div class="price-badge-tag operator-tag">Operator</div></div>
                            <div class="price-value">Rp 1.600.000</div>
                        </div>
                        <div class="price-item">
                            <div><div class="price-label">Jenjang 1</div><div class="price-badge-tag operator-tag">Operator</div></div>
                            <div class="price-value">Rp 1.500.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Persyaratan Dokumen --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ul class="check-list">
                        <li>Ijazah (sesuai skema yang diajukan)</li>
                        <li>E-KTP</li>
                        <li>Akun E-SIMPAN / SIKI (bagi yang sudah memiliki SKK/SKA/SKT)</li>
                        <li>NPWP (wajib untuk jenjang ahli)</li>
                        <li>Daftar Riwayat Hidup</li>
                        <li>Referensi Kerja (sesuai skema yang diajukan)</li>
                        <li>Pas Foto formal (background merah)</li>
                    </ul>
                </div>

                {{-- Alur --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Alur Pembuatan SKK Konstruksi</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Pengajuan</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Tinjauan berkas permohonan</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Asesmen</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">Penerbitan SKK Konstruksi</div></li>
                    </ol>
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

/* Sub-section title */
.sub-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E3A5F;
    margin-bottom: 10px;
    padding-bottom: 6px;
    border-bottom: 2px solid #F3F4F6;
}

/* Jenjang Grid */
.jenjang-grid {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.jenjang-item {
    flex: 1;
    min-width: 90px;
    text-align: center;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    padding: 10px 8px;
    background: #FAFAFA;
}
.jenjang-badge {
    font-weight: 700;
    font-size: 13px;
    border-radius: 5px;
    padding: 3px 10px;
    display: inline-block;
    margin-bottom: 6px;
}
.jenjang-badge.operator { background: #EEF2FF; color: #4338CA; }
.jenjang-badge.teknisi  { background: #FFF7ED; color: #C2410C; }
.jenjang-badge.ahli     { background: #F0FDF4; color: #15803D; }
.jenjang-label { font-size: 12px; color: #6B7280; font-weight: 500; }

/* Bonus Box */
.bonus-box {
    margin-top: 16px;
    background: linear-gradient(135deg, #FFFBEB 0%, #FFF9F0 100%);
    border: 1px solid #FCD34D;
    border-radius: 10px;
    padding: 14px 16px;
}
.bonus-title {
    font-weight: 700;
    font-size: 13.5px;
    color: #92400E;
    margin-bottom: 10px;
}
.bonus-title i { color: #F59E0B; margin-right: 6px; }
.bonus-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.bonus-list li {
    font-size: 13px;
    color: #78350F;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}
.bonus-list li i { color: #22C55E; margin-top: 2px; flex-shrink: 0; }

/* Harga */
.price-list { display: flex; flex-direction: column; gap: 8px; }
.price-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 16px;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    background: #FAFAFA;
}
.price-item.highlight {
    background: #FFF5F5;
    border-color: #880f06;
}
.price-label { font-weight: 600; font-size: 14px; color: #1E3A5F; }
.price-badge-tag {
    font-size: 11px;
    font-weight: 600;
    color: #15803D;
    background: #F0FDF4;
    border-radius: 4px;
    padding: 1px 7px;
    display: inline-block;
    margin-top: 3px;
}
.price-badge-tag.teknisi-tag { color: #C2410C; background: #FFF7ED; }
.price-badge-tag.operator-tag { color: #4338CA; background: #EEF2FF; }
.fresh-badge {
    font-size: 11px;
    font-weight: 600;
    background: #F3F4F6;
    color: #6B7280;
    border-radius: 4px;
    padding: 1px 7px;
    margin-left: 6px;
    vertical-align: middle;
}
.price-value { font-weight: 700; font-size: 15px; color: #880f06; white-space: nowrap; }
</style>

@endsection