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
                        <li>Free Konsultasi pendirian Yayasan</li>
                        <li>Penyusunan Anggaran Dasar (AD) Yayasan</li>
                        <li>Akta Notaris pendirian Yayasan</li>
                        <li>Pengesahan oleh Kemenkumham</li>
                        <li>NPWP Yayasan</li>
                        <li>NIB melalui OSS RBA</li>
                        <li><strong>Bonus:</strong> Voucher Rp 500.000 untuk perijinan lanjutan*</li>
                        <li><strong>Bonus:</strong> Desain Logo, Kop Surat &amp; Stempel Yayasan</li>
                    </ul>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:12px">* Syarat dan ketentuan berlaku</p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pendirian Yayasan Umum</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 6.500.000</div>
                        </div>
                                            <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pendirian Yayasan SPPG</h2>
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
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Tahapan Proses Pendirian Yayasan</h2>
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
                    <h2 class="section-title"><i class="fas fa-star"></i> Keunggulan Mendirikan Yayasan</h2>
                    <ul class="check-list">
                        <li>Badan hukum resmi diakui negara untuk kegiatan sosial, keagamaan, dan kemanusiaan</li>
                        <li>Dapat menerima hibah, donasi, dan sumbangan dari dalam maupun luar negeri</li>
                        <li>Aset Yayasan terpisah dan terlindungi dari kepentingan pribadi pendiri</li>
                        <li>Dapat mendirikan badan usaha untuk mendukung kegiatan Yayasan</li>
                        <li>Lebih dipercaya oleh donatur dan lembaga internasional</li>
                        <li>Dapat mengajukan izin operasional lembaga pendidikan, kesehatan, dan sosial</li>
                    </ul>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa minimal kekayaan awal untuk mendirikan Yayasan?</div>
                            <div class="faq-a">Berdasarkan UU No. 16 Tahun 2001 jo. UU No. 28 Tahun 2004, Yayasan yang didirikan oleh WNI minimal memiliki kekayaan awal dipisahkan sebesar Rp 10.000.000. Untuk Yayasan yang didirikan WNA atau bersama WNA, minimal Rp 100.000.000.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pendirian Yayasan?</div>
                            <div class="faq-a">Proses pendirian Yayasan umumnya membutuhkan waktu 14–21 hari kerja, mulai dari pembuatan akta notaris hingga pengesahan oleh Kemenkumham.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah Yayasan bisa menjalankan kegiatan usaha?</div>
                            <div class="faq-a">Ya, Yayasan dapat mendirikan badan usaha atau berpartisipasi dalam badan usaha lain dengan syarat penyertaan modal maksimal 25% dari total kekayaan Yayasan, selama kegiatan usaha tersebut sesuai dengan maksud dan tujuan Yayasan.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah pendiri Yayasan bisa menjadi pengurus?</div>
                            <div class="faq-a">Pendiri Yayasan tidak dapat merangkap sebagai Pembina, Pengurus, maupun Pengawas. Namun pendiri dapat diangkat menjadi anggota Pembina apabila Yayasan tidak memiliki orang lain yang bersedia menjadi Pembina.</div>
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
