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
                        <li>Free Konsultasi pendirian Perkumpulan</li>
                        <li>Penyusunan Anggaran Dasar (AD) dan Anggaran Rumah Tangga (ART)</li>
                        <li>Akta Notaris pendirian Perkumpulan</li>
                        <li>Pengesahan oleh Kemenkumham</li>
                        <li>NPWP Perkumpulan</li>
                        <li>NIB melalui OSS RBA</li>
                        <li><strong>Bonus:</strong> Voucher Rp 500.000 untuk perijinan lanjutan*</li>
                        <li><strong>Bonus:</strong> Desain Logo, Kop Surat &amp; Stempel Perkumpulan</li>
                    </ul>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:12px">* Syarat dan ketentuan berlaku</p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pendirian Perkumpulan</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 7.500.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- Dokumen yang Dibutuhkan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Dokumen yang Dibutuhkan</h2>
                    <ul class="check-list">
                        @foreach($data['dokumen'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>

                {{-- Tahapan Proses --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Tahapan Proses Pendirian Perkumpulan</h2>
                    <ol class="step-list">
                        @foreach($data['proses'] as $i => $step)
                            <li class="step-item">
                                <div class="step-num">{{ $i + 1 }}</div>
                                <div class="step-text">{{ $step }}</div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Keunggulan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-star"></i> Keunggulan Mendirikan Perkumpulan</h2>
                    <ul class="check-list">
                        <li>Badan hukum resmi untuk wadah kepentingan bersama anggota</li>
                        <li>Lebih fleksibel dibandingkan Yayasan dalam hal keanggotaan dan kepengurusan</li>
                        <li>Anggota memiliki hak suara dalam rapat dan pengambilan keputusan</li>
                        <li>Dapat menghimpun iuran anggota sebagai sumber dana kegiatan</li>
                        <li>Cocok untuk asosiasi profesi, komunitas, organisasi kemasyarakatan</li>
                        <li>Dapat mengikuti program hibah dan pendanaan dari pemerintah maupun swasta</li>
                    </ul>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Apa perbedaan Perkumpulan dan Yayasan?</div>
                            <div class="faq-a">Perkumpulan adalah badan hukum berbasis anggota, di mana anggota memiliki hak suara dan dapat mengubah AD/ART melalui rapat. Yayasan adalah badan hukum berbasis kekayaan yang dipisahkan untuk tujuan sosial, keagamaan, atau kemanusiaan tanpa keanggotaan yang berhak suara.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa minimal anggota untuk mendirikan Perkumpulan?</div>
                            <div class="faq-a">Perkumpulan minimal didirikan oleh 3 (tiga) orang pendiri sebagai anggota. Tidak ada ketentuan jumlah modal awal minimum seperti pada Yayasan.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pendirian Perkumpulan?</div>
                            <div class="faq-a">Proses pendirian Perkumpulan umumnya membutuhkan waktu 14–21 hari kerja, mulai dari pembuatan akta notaris hingga pengesahan oleh Kemenkumham.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah Perkumpulan bisa menjalankan kegiatan usaha?</div>
                            <div class="faq-a">Perkumpulan dapat menjalankan kegiatan usaha yang bersifat nirlaba sesuai dengan tujuan dan maksud pendiriannya. Keuntungan yang diperoleh tidak boleh dibagikan kepada anggota, melainkan digunakan untuk kegiatan organisasi.</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar --}}
            <div>@include('layanan._sidebar', ['data' => $data])</div>
        </div>
    </div>
</section>

<style>
/* FAQ */
.faq-list { display: flex; flex-direction: column; gap: 14px; }
.faq-item { border: 1px solid #E5E7EB; border-radius: 8px; padding: 14px 16px; }
.faq-q { font-weight: 700; font-size: 14px; color: #1E3A5F; margin-bottom: 6px; }
.faq-a { font-size: 13.5px; color: #6B7280; line-height: 1.6; }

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
