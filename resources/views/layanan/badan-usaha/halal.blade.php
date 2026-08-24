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
                        <li>Sertifikat HALAL</li>
                        <li>Sertifikat Pelatihan BPJPH</li>
                        <li>Sertifikat Kompetensi BNSP</li>
                        <li>Proses Cepat</li>
                    </ul>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Sertifikasi Halal</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 21.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        <strong>Sertifikasi Halal Reguler</strong> adalah proses sertifikasi halal yang ditujukan untuk usaha menengah
                        dan besar, atau usaha mikro dan kecil (UMK) yang tidak memenuhi kriteria Self Declare. Dalam skema ini,
                        pemeriksaan halal dilakukan oleh Lembaga Pemeriksa Halal (LPH) dan ditetapkan oleh Majelis Ulama Indonesia
                        (MUI) sebelum diterbitkan sertifikat halal oleh Badan Penyelenggara Jaminan Produk Halal (BPJPH).
                    </p>
                </div>

                {{-- Persyaratan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Sertifikasi Halal Skema Reguler</h2>

                    <h3 class="sub-title">Skala Usaha</h3>
                    <p class="desc-text">Pelaku usaha harus memiliki Nomor Induk Berusaha (NIB) dan termasuk dalam kategori usaha mikro kecil, menengah atau besar.</p>

                    <h3 class="sub-title">Jenis Produk</h3>
                    <p class="desc-text">Produk yang diajukan berupa barang atau jasa.</p>

                    <h3 class="sub-title">Bahan yang Digunakan</h3>
                    <p class="desc-text">Bahan yang akan dibuktikan kehalalannya melalui proses audit yang dilakukan oleh Auditor Halal.</p>

                    <h3 class="sub-title">Proses Produksi</h3>
                    <ul class="check-list">
                        <li>Proses produksi sederhana atau kompleks.</li>
                        <li>Menggunakan peralatan produksi dengan teknologi sederhana, semi otomatis, atau otomatis (usaha rumahan atau pabrikan).</li>
                        <li>Memiliki lokasi, tempat, dan alat proses produk halal yang terpisah dengan yang tidak halal (jika juga memproduksi produk tidak halal).</li>
                    </ul>

                    <h3 class="sub-title">Legalitas dan Dokumen Pendukung</h3>
                    <ul class="check-list">
                        <li>Memiliki atau tidak memiliki surat izin edar (PIRT/MD/UMOT/UKOT), Sertifikat Laik Hygiene Sanitasi (SLHS) untuk produk makanan/minuman dengan daya simpan kurang dari tujuh hari (jika ada), atau izin industri lainnya dari dinas/instansi terkait.</li>
                        <li>Memiliki outlet dan/atau fasilitas produksi minimal di satu lokasi.</li>
                        <li>Telah berproduksi secara aktif minimal satu tahun sebelum pengajuan permohonan.</li>
                        <li>Surat Keputusan Penetapan Penyelia Halal.</li>
                        <li>Daftar riwayat hidup penyelia halal.</li>
                        <li>Sertifikat pelatihan dan/atau kompetensi penyelia halal.</li>
                    </ul>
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

/* Sub title */
.sub-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E3A5F;
    margin: 16px 0 8px;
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