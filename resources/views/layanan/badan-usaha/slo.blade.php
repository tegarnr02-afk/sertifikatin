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
                        <li>Sertifikat Laik Operasi (SLO)</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7;margin-bottom:10px">
                        Sertifikat Laik Operasi (SLO) adalah pengakuan formal suatu instalasi tenaga listrik telah berfungsi dan dinyatakan siap dioperasikan sebagaimana kesesuaian persyaratan yang ditentukan (laik operasi).
                    </p>
                    <p style="font-size:14px;color:#374151;line-height:1.7">
                        SLO wajib dimiliki oleh berbagai instalasi tenaga listrik Indonesia karena potensi kecelakaan dan kerugian yang sangat dekat dengan sumber daya manusia di sekitar instansi.
                    </p>
                </div>

                {{-- Ruang Lingkup --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-th-list"></i> Ruang Lingkup SLO</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Pemeriksaan Dokumen</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Pemeriksaan Kesesuaian Desain</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Pemeriksaan Visual</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">Evaluasi Hasil Uji Peralatan dan Sistem</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">Pengujian Unit</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Pemeriksaan Dampak Lingkungan</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">Pemeriksaan Pengelolaan Sistem Proteksi Korosif</div></li>
                    </ol>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Biaya SLO</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Daya 450 VA</div>
                                <div class="price-desc">Instalasi daya terkecil</div>
                            </div>
                            <div class="price-value">Rp 100.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Daya 197.000 VA</div>
                                <div class="price-desc">Instalasi daya besar</div>
                            </div>
                            <div class="price-value">Rp 4.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Biaya mulai dari Daya 450 VA hingga 197.000 VA. Harga menyesuaikan besaran daya yang diajukan. Syarat dan ketentuan berlaku.</p>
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