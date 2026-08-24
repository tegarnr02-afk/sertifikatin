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
                        <li>Free Konsultasi</li>
                        <li>Pengecekan Nama Badan Usaha</li>
                        <li>Akta Notaris</li>
                        <li>SK Kemenkumham</li>
                        <li>Akun OSS RBA</li>
                        <li>Pengurusan NIB</li>
                        <li>NPWP Perusahaan</li>
                    </ul>

                    <h3 class="bonus-title"><i class="fas fa-star"></i> Bonus</h3>
                    <ul class="check-list">
                        <li>Voucher Rp 500.000 (perijinan lanjutan)*</li>
                        <li>Desain Logo</li>
                        <li>Desain Kop Surat</li>
                        <li>Desain Stempel</li>
                    </ul>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:12px">* Syarat dan Ketentuan berlaku</p>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        Pendirian PT (Perseroan Terbatas) adalah proses pembentukan badan usaha yang berbadan hukum di Indonesia.
                        Proses ini melibatkan beberapa langkah, mulai dari persiapan data pendiri hingga pengesahan badan hukum
                        oleh Kementerian Hukum dan Hak Asasi Manusia (KEMENKUMHAM RI).
                    </p>

                    <h3 class="sub-title">Syarat Pendirian PT sesuai UU Cipta Kerja</h3>
                    <ul class="check-list">
                        <li>Memiliki minimal dua orang pendiri.</li>
                        <li>Memiliki modal awal sesuai dengan ketentuan yang berlaku.</li>
                        <li>Setiap pendiri PT diwajibkan untuk mengambil bagian saham pada saat pendirian PT.</li>
                        <li>Memiliki nama yang unik dan belum digunakan oleh perusahaan lain.</li>
                    </ul>
                </div>

                {{-- Dokumen yang Dibutuhkan --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen Pendirian PT</h2>
                    <ul class="check-list">
                        <li>KTP dan NPWP para pemegang saham, direksi, serta komisaris</li>
                        <li>Email dan nomor telepon direksi dan komisaris</li>
                        <li>Nomor telepon dan email perusahaan</li>
                        <li>Pengisian formulir pendaftaran PT</li>
                        <li>Tanda tangan pada dokumen notaris</li>
                    </ul>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Paket Harga</h2>
                    <div class="price-list">
                        <div class="price-item">
                            <div class="price-label">Kecil <span class="price-desc">(Modal dasar s/d 5 Miliar)</span></div>
                            <div class="price-value">Rp 5.500.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">Menengah <span class="price-desc">(Modal dasar 5–10 Miliar)</span></div>
                            <div class="price-value">Rp 7.500.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">Besar <span class="price-desc">(Modal dasar &gt; 10 Miliar)</span></div>
                            <div class="price-value">Rp 8.500.000</div>
                        </div>
                        <div class="price-item">
                            <div class="price-label">PMA <span class="price-desc">(Modal dasar &gt; 10 Miliar)</span></div>
                            <div class="price-value">Rp 10.000.000</div>
                        </div>
                    </div>
                </div>

                {{-- Tahapan Proses --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Prosedur Pendirian PT</h2>
                    <ol class="step-list">
                        <li class="step-item">
                            <div class="step-num">1</div>
                            <div class="step-text">
                                <strong>Menentukan Pendiri PT</strong><br>
                                PT harus didirikan oleh minimal 2 orang atau lebih, baik perorangan warga negara Indonesia atau asing,
                                maupun badan hukum Indonesia atau asing, sesuai dengan ketentuan Pasal 7 ayat (1) UU No. 40/2007
                                tentang Perseroan Terbatas.
                            </div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">2</div>
                            <div class="step-text">
                                <strong>Menyiapkan Nama dan Data Perusahaan</strong><br>
                                Para pendiri PT harus menyepakati nama PT, lokasi usaha, bidang usaha, modal, pengurus, dan informasi lain
                                yang akan dimasukkan dalam akta pendirian PT.
                            </div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">3</div>
                            <div class="step-text">
                                <strong>Menyusun Akta Pendirian PT</strong><br>
                                Akta Pendirian PT wajib disusun oleh Notaris menggunakan bahasa Indonesia sesuai dengan ketentuan
                                UU No. 2/2014 tentang Jabatan Notaris. Notaris akan menyusun akta autentik berdasarkan kesepakatan
                                para pendiri PT.
                            </div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">4</div>
                            <div class="step-text">
                                <strong>Mengajukan Pengesahan Kepada Kementerian</strong><br>
                                Akta Pendirian PT harus mendapatkan pengesahan dari Menteri Hukum dan Hak Asasi Manusia melalui
                                sistem SABH (Sistem Administrasi Badan Hukum). Pengesahan ini akan menghasilkan Surat Keputusan
                                Pengesahan Badan Hukum PT.
                            </div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">5</div>
                            <div class="step-text">
                                <strong>Mendapatkan NPWP Perusahaan</strong>
                            </div>
                        </li>
                        <li class="step-item">
                            <div class="step-num">6</div>
                            <div class="step-text">
                                <strong>Mendapatkan NIB / Izin Usaha</strong>
                            </div>
                        </li>
                    </ol>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pendirian PT?</div>
                            <div class="faq-a">Proses pendirian PT umumnya membutuhkan waktu 3 - 4 hari kerja, mulai dari pembuatan akta notaris hingga terbitnya NIB di OSS RBA, tergantung kelengkapan dokumen.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa modal minimum untuk mendirikan PT?</div>
                            <div class="faq-a">Berdasarkan UU Cipta Kerja, tidak ada ketentuan modal minimum untuk PT yang didirikan oleh UMK. Untuk PT umum, modal dasar minimum adalah Rp 50.000.000.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Berapa minimal pemegang saham PT?</div>
                            <div class="faq-a">PT minimal didirikan oleh 2 (dua) orang pemegang saham. Pengecualian berlaku untuk PT yang seluruh sahamnya dimiliki negara atau PT persero.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah bisa mendirikan PT tanpa datang ke kantor?</div>
                            <div class="faq-a">Ya, proses pendirian PT dapat dilakukan secara online. Anda hanya perlu mengirimkan dokumen yang diperlukan dan kami akan mengurus seluruh prosesnya.</div>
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
/* FAQ */
.faq-list { display: flex; flex-direction: column; gap: 14px; }
.faq-item { border: 1px solid #E5E7EB; border-radius: 8px; padding: 14px 16px; }
.faq-q { font-weight: 700; font-size: 14px; color: #1E3A5F; margin-bottom: 6px; }
.faq-a { font-size: 13.5px; color: #6B7280; line-height: 1.6; }

/* Bonus title */
.bonus-title {
    font-size: 15px;
    font-weight: 700;
    color: #1E3A5F;
    margin: 18px 0 10px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.bonus-title i { color: #F59E0B; }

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
    padding: 12px 16px;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    background: #FAFAFA;
}
.price-label { font-weight: 600; font-size: 14px; color: #1E3A5F; }
.price-desc { font-weight: 400; font-size: 12px; color: #9CA3AF; }
.price-value { font-weight: 700; font-size: 15px; color: #880f06; }
</style>

@endsection