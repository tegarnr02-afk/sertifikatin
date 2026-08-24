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
                        <li>Laporan WLKP</li>
                    </ul>
                </div>
                
                 {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p class="desc-text">
                        WLKP adalah Wajib Lapor Ketenagakerjaan Perusahaan, yaitu salah satu layanan ketenagakerjaan pada Portal
                        kemnaker.go.id yang berhubungan dengan informasi perusahaan. Di dalam laporan tersebut harus memuat
                        keterangan seperti identitas perusahaan, hubungan ketenagakerjaan, perlindungan ketenagakerjaan, kesempatan
                        kerja, dan lain sebagainya. Apabila perusahaan lalai dalam menjalankan kewajiban ini, maka akan dikenakan sanksi.
                    </p>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Harga Pelaporan WLKP</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div class="price-label">Paket Standar</div>
                            <div class="price-value">Rp 2.000.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>


                {{-- Persyaratan Dokumen --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-folder-open"></i> Persyaratan Dokumen</h2>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Nama pengelola akun dalam pelaporan WLKP online (harus sudah memiliki e-KTP dan email aktif, disarankan bukan email umum perusahaan)</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">WLKP terakhir (jika sudah pernah melakukan pelaporan secara manual sebelumnya)</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Identitas perusahaan (jika akan melaporkan perusahaan cabang, harus mengetahui No. Perizinan dan NIB sesuai yang sudah dimasukkan perusahaan pusat)</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">NIB (Nomor Induk Berusaha)</div></li>
                        <li class="step-item"><div class="step-num">5</div><div class="step-text">NPWP Perusahaan</div></li>
                        <li class="step-item"><div class="step-num">6</div><div class="step-text">Nomor BPJS Ketenagakerjaan</div></li>
                        <li class="step-item"><div class="step-num">7</div><div class="step-text">Data BPJS Kesehatan</div></li>
                        <li class="step-item"><div class="step-num">8</div><div class="step-text">Akta Pendirian</div></li>
                        <li class="step-item"><div class="step-num">9</div><div class="step-text">Data Karyawan: NIK, Nama Lengkap, Jenis Kelamin, Tgl Lahir, Kode &amp; Nama Jabatan, Pendidikan, Status (PKWTT/PKWT), Alamat, dan Keterangan Disabilitas</div></li>
                    </ol>
                </div>

                {{-- Alur Proses --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tasks"></i> Alur Proses WLKP</h2>

                    <h3 class="sub-title">Bagi Perusahaan yang Sudah Berdiri</h3>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Registrasi atau login akun di www.kemnaker.go.id dan menuju laman WLKP</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Melengkapi data-data perusahaan</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Melaporkan WLKP</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">Mencetak laporan</div></li>
                    </ol>

                    <h3 class="sub-title">Bagi Perusahaan yang Baru Berdiri</h3>
                    <ol class="step-list">
                        <li class="step-item"><div class="step-num">1</div><div class="step-text">Daftarkan perusahaan melalui www.oss.go.id untuk mendapatkan NIB</div></li>
                        <li class="step-item"><div class="step-num">2</div><div class="step-text">Setelah mendapatkan NIB, email yang didaftarkan di OSS akan otomatis mendapat undangan untuk login ke WLKP</div></li>
                        <li class="step-item"><div class="step-num">3</div><div class="step-text">Login dengan akun yang didaftarkan pada sistem OSS setelah menerima undangan WLKP</div></li>
                        <li class="step-item"><div class="step-num">4</div><div class="step-text">Melengkapi data kondisi perusahaan dan membuat laporan WLKP</div></li>
                    </ol>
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