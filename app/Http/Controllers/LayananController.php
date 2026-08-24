<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /*
    |----------------------------------------------------------------------
    | Halaman Daftar Layanan — mengambil dari database
    |----------------------------------------------------------------------
    */
    public function index(Request $request)
{
    $query = Service::active()->with('category')->orderBy('sort_order')->orderBy('name');

    if ($search = $request->input('search')) {
        $query->where(fn($q) => $q->where('name', 'like', "%$search%")
            ->orWhere('short_description', 'like', "%$search%"));
    }
    if ($category = $request->input('category')) {
        $query->whereHas('category', fn($q) => $q->where('name', $category));
    }

    $services = $query->get();

    // Hanya kategori yang punya minimal 1 layanan aktif (perilaku sama seperti sebelumnya)
    $categories = \App\Models\Category::whereHas('services', fn($q) => $q->active())
        ->orderBy('name')
        ->pluck('name');

    return view('layanan.index', compact('services', 'categories'));
}

    /*
    |----------------------------------------------------------------------
    | Halaman Detail Layanan — mengambil dari database
    |----------------------------------------------------------------------
    */
   public function show(Service $service)
{
    abort_unless($service->status === 'active', 404);

    $related = Service::active()
        ->where('id', '!=', $service->id)
        ->where('category_id', $service->category_id)
        ->limit(5)
        ->get();

    return view('layanan.show', compact('service', 'related'));
}

    /*
    |----------------------------------------------------------------------
    | Data layanan terpusat — ubah di sini untuk update konten
    |----------------------------------------------------------------------
    */
    private function isoData(): array
    {
        return [
            '9001' => [
                'kode' => '9001',
                'nama' => 'ISO 9001',
                'judul' => 'Sistem Manajemen Mutu',
                'deskripsi' => 'ISO 9001 adalah standar internasional untuk Sistem Manajemen Mutu (SMM) yang membantu organisasi memastikan produk dan layanan memenuhi kebutuhan pelanggan secara konsisten.',
                'manfaat' => ['Meningkatkan kepuasan pelanggan', 'Efisiensi operasional', 'Kredibilitas bisnis', 'Akses pasar global', 'Pengurangan pemborosan & biaya'],
                'tahapan' => ['Konsultasi & Gap Analysis', 'Pelatihan & Awareness', 'Penyusunan Dokumen', 'Implementasi Sistem', 'Audit Internal', 'Audit Sertifikasi', 'Penerbitan Sertifikat'],
                'icon' => 'fa-certificate',
            ],
            '14001' => [
                'kode' => '14001',
                'nama' => 'ISO 14001',
                'judul' => 'Sistem Manajemen Lingkungan',
                'deskripsi' => 'ISO 14001 adalah standar internasional untuk Sistem Manajemen Lingkungan (SML) yang membantu organisasi meningkatkan kinerja lingkungan, memenuhi kewajiban hukum, dan mencapai tujuan lingkungan.',
                'manfaat' => ['Kepatuhan regulasi lingkungan', 'Pengurangan dampak lingkungan', 'Efisiensi penggunaan sumber daya', 'Reputasi perusahaan meningkat', 'Akses tender pemerintah & swasta'],
                'tahapan' => ['Konsultasi & Gap Analysis', 'Identifikasi Aspek Lingkungan', 'Penyusunan Dokumen SML', 'Implementasi', 'Audit Internal', 'Audit Sertifikasi', 'Penerbitan Sertifikat'],
                'icon' => 'fa-leaf',
            ],
            '22000' => [
                'kode' => '22000',
                'nama' => 'ISO 22000',
                'judul' => 'Sistem Manajemen Keamanan Pangan',
                'deskripsi' => 'ISO 22000 adalah standar internasional untuk Sistem Manajemen Keamanan Pangan yang berlaku untuk seluruh rantai pasokan makanan, dari produsen bahan baku hingga ke konsumen akhir.',
                'manfaat' => ['Jaminan keamanan pangan', 'Kepercayaan konsumen & mitra', 'Akses pasar ekspor', 'Terintegrasi dengan HACCP', 'Kepatuhan regulasi pangan'],
                'tahapan' => ['Konsultasi Awal', 'Analisis Bahaya Pangan', 'Penyusunan HACCP Plan', 'Dokumentasi Sistem', 'Implementasi', 'Audit Internal', 'Sertifikasi'],
                'icon' => 'fa-utensils',
            ],
            '45001' => [
                'kode' => '45001',
                'nama' => 'ISO 45001',
                'judul' => 'Sistem Manajemen K3',
                'deskripsi' => 'ISO 45001 adalah standar internasional Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) yang membantu organisasi menyediakan tempat kerja yang aman dan sehat, mencegah cedera dan sakit.',
                'manfaat' => ['Penurunan angka kecelakaan kerja', 'Kepatuhan UU K3 Indonesia', 'Meningkatkan produktivitas', 'Menurunkan biaya kompensasi', 'Kepercayaan karyawan & klien'],
                'tahapan' => ['Konsultasi & Identifikasi Bahaya', 'Penilaian Risiko K3', 'Penyusunan Dokumen', 'Implementasi Program K3', 'Audit Internal', 'Audit Sertifikasi', 'Penerbitan Sertifikat'],
                'icon' => 'fa-hard-hat',
            ],
            '37001' => [
                'kode' => '37001',
                'nama' => 'ISO 37001',
                'judul' => 'Sistem Manajemen Anti Penyuapan',
                'deskripsi' => 'ISO 37001 adalah standar internasional untuk Sistem Manajemen Anti Penyuapan (SMAP) yang membantu organisasi mencegah, mendeteksi, dan menangani penyuapan.',
                'manfaat' => ['Bukti komitmen anti korupsi', 'Persyaratan tender pemerintah', 'Mitigasi risiko hukum', 'Kepercayaan investor & mitra', 'Budaya organisasi berintegritas'],
                'tahapan' => ['Konsultasi & Penilaian Risiko', 'Penyusunan Kebijakan Anti Suap', 'Dokumentasi Prosedur', 'Pelatihan Karyawan', 'Implementasi Kontrol', 'Audit Internal', 'Sertifikasi'],
                'icon' => 'fa-shield-alt',
            ],
            '27001' => [
                'kode' => '27001',
                'nama' => 'ISO 27001',
                'judul' => 'Sistem Manajemen Keamanan Informasi',
                'deskripsi' => 'ISO 27001 adalah standar internasional untuk Sistem Manajemen Keamanan Informasi (SMKI) yang membantu organisasi melindungi aset informasi dari ancaman keamanan siber.',
                'manfaat' => ['Perlindungan data & aset digital', 'Kepatuhan regulasi data (PDPA)', 'Kepercayaan klien & mitra', 'Pencegahan kebocoran data', 'Keunggulan kompetitif di sektor IT'],
                'tahapan' => ['Konsultasi & Inventarisasi Aset', 'Penilaian Risiko Keamanan', 'Statement of Applicability', 'Implementasi Kontrol', 'Audit Internal', 'Audit Sertifikasi', 'Penerbitan Sertifikat'],
                'icon' => 'fa-lock',
            ],
        ];
    }

    private function bundleData(): array
    {
        return [
            'non-akreditasi' => [
                'tipe' => 'non-akreditasi',
                'judul' => 'Paket ISO 9001, 45001, 14001 Akreditasi Internasional IACUS',
                'badge' => 'Hemat & Cepat',
                'deskripsi' => 'Paket bundling tiga sertifikasi ISO sekaligus dengan biaya lebih hemat. Cocok untuk perusahaan yang membutuhkan sertifikat ISO untuk keperluan tender tanpa akreditasi internasional.',
            ],
            'akreditasi-internasional' => [
                'tipe' => 'akreditasi-internasional',
                'judul' => 'Paket ISO 9001, 45001, 14001 Akreditasi Internasional',
                'badge' => 'Diakui Global',
                'deskripsi' => 'Paket bundling tiga sertifikasi ISO dengan akreditasi dari lembaga internasional (IAF MLA). Diakui di seluruh dunia dan memenuhi persyaratan tender internasional.',
            ],
            'akreditasi-kan' => [
                'tipe' => 'akreditasi-kan',
                'judul' => 'Paket ISO 9001, 45001, 14001 Akreditasi KAN',
                'badge' => 'Akreditasi Nasional',
                'deskripsi' => 'Paket bundling tiga sertifikasi ISO dengan akreditasi dari Komite Akreditasi Nasional (KAN). Diakui pemerintah Indonesia dan memenuhi persyaratan tender LPSE/pengadaan pemerintah.',
            ],
        ];
    }

    /*
    |----------------------------------------------------------------------
    | Pendirian Perusahaan
    |----------------------------------------------------------------------
    */
    public function pendirianPt()
    {
        $data = [
            'title' => 'Pendirian PT (Perseroan Terbatas)',
            'breadcrumb' => 'Pendirian PT',
            'kategori' => 'Pendirian Perusahaan',
            'icon' => 'fa-building',
            'deskripsi' => 'Layanan pendirian Perseroan Terbatas (PT) secara resmi dan legal sesuai UU Cipta Kerja. Kami mengurus seluruh proses dari pembuatan akta notaris hingga terbitnya NIB di OSS.',
            'dokumen' => ['KTP & NPWP semua pendiri/direksi', 'Alamat domisili kantor', 'Modal dasar & modal disetor', 'Bidang usaha (KBLI)', 'Nama PT (3 pilihan)'],
            'proses' => ['Konsultasi nama & bidang usaha', 'Pembuatan Akta Pendirian Notaris', 'SK Menkumham', 'NPWP Perusahaan', 'NIB melalui OSS', 'Dokumen selesai'],
            'view' => 'layanan.pendirian.pt',
        ];
        return view($data['view'], compact('data'));
    }

    public function pendirianCv()
    {
        $data = [
            'title' => 'Pendirian CV (Commanditaire Vennootschap)',
            'breadcrumb' => 'Pendirian CV',
            'kategori' => 'Pendirian Perusahaan',
            'icon' => 'fa-store',
            'deskripsi' => 'Layanan pendirian CV (Persekutuan Komanditer) yang cepat dan terpercaya. CV adalah pilihan tepat untuk usaha kecil–menengah yang membutuhkan badan usaha legal dengan biaya lebih terjangkau.',
            'dokumen' => ['KTP sekutu aktif & sekutu komanditer', 'NPWP semua sekutu', 'Alamat domisili kantor', 'Bidang usaha (KBLI)', 'Nama CV'],
            'proses' => ['Konsultasi awal', 'Pembuatan Akta Pendirian CV', 'Pendaftaran di Pengadilan Negeri', 'NPWP CV', 'NIB melalui OSS', 'Dokumen selesai'],
            'view' => 'layanan.pendirian.cv',
        ];
        return view($data['view'], compact('data'));
    }

    public function pendirianKoperasi()
    {
        $data = [
            'title' => 'Pendirian Koperasi',
            'breadcrumb' => 'Pendirian Koperasi',
            'kategori' => 'Pendirian Perusahaan',
            'icon' => 'fa-handshake',
            'deskripsi' => 'Layanan pendirian koperasi primer maupun sekunder sesuai UU No. 25 Tahun 1992 dan perubahannya. Kami membantu dari penyusunan AD/ART hingga pengesahan oleh Dinas Koperasi.',
            'dokumen' => ['KTP minimal 20 orang pendiri', 'NPWP pendiri', 'Alamat domisili', 'Rencana kegiatan usaha', 'Daftar pengurus & pengawas'],
            'proses' => ['Rapat pembentukan', 'Penyusunan AD/ART', 'Akta Notaris', 'Pengesahan Dinas Koperasi', 'NPWP Koperasi', 'NIB melalui OSS'],
            'view' => 'layanan.pendirian.koperasi',
        ];
        return view($data['view'], compact('data'));
    }

    public function pendirianYayasan()
    {
        $data = [
            'title' => 'Pendirian Yayasan',
            'breadcrumb' => 'Pendirian Yayasan',
            'kategori' => 'Pendirian Perusahaan',
            'icon' => 'fa-university',
            'deskripsi' => 'Layanan pendirian yayasan secara legal sesuai peraturan perundang-undangan yang berlaku di Indonesia.',
            'dokumen' => [
                'KTP pendiri',
                'NPWP pendiri',
                'Nama yayasan',
                'Alamat yayasan',
                'Struktur pengurus'
            ],
            'proses' => [
                'Konsultasi',
                'Pembuatan Akta Notaris',
                'Pengesahan Kemenkumham',
                'NPWP Yayasan',
                'NIB OSS'
            ],
            'view' => 'layanan.pendirian.yayasan',
        ];

        return view($data['view'], compact('data'));
    }

    public function pendirianPerkumpulan()
    {
        $data = [
            'title' => 'Pendirian Perkumpulan',
            'breadcrumb' => 'Pendirian Perkumpulan',
            'kategori' => 'Pendirian Perusahaan',
            'icon' => 'fa-users',
            'deskripsi' => 'Layanan pendirian perkumpulan berbadan hukum secara resmi sesuai peraturan perundang-undangan di Indonesia. Cocok untuk organisasi sosial, komunitas, dan organisasi non-profit.',
            'dokumen' => [
                'KTP para pendiri',
                'NPWP pendiri',
                'Nama perkumpulan',
                'Alamat domisili',
                'Struktur pengurus',
                'AD/ART perkumpulan'
            ],
            'proses' => [
                'Konsultasi & penentuan nama',
                'Penyusunan AD/ART',
                'Pembuatan Akta Notaris',
                'Pengesahan Kemenkumham',
                'NPWP Perkumpulan',
                'NIB OSS (jika diperlukan)'
            ],
            'view' => 'layanan.pendirian.perkumpulan',
        ];

        return view($data['view'], compact('data'));
    }

    /*
    |----------------------------------------------------------------------
    | Sertifikasi ISO — masing-masing kode punya view tersendiri
    | sehingga konten & harga bisa diubah per-ISO tanpa mempengaruhi yang lain.
    | View path: resources/views/layanan/iso/{kode}.blade.php
    |----------------------------------------------------------------------
    */
    public function iso($kode)
    {
        $list = $this->isoData();
        if (!isset($list[$kode]))
            abort(404);
        $iso = $list[$kode];

        // Setiap kode ISO memiliki file view-nya sendiri
        return view('layanan.iso.' . $kode, compact('iso'));
    }

    public function haccp()
    {
        $data = [
            'title' => 'Sertifikasi HACCP',
            'breadcrumb' => 'Sertifikasi HACCP',
            'kategori' => 'Sertifikasi ISO',
            'icon' => 'fa-flask',
            'deskripsi' => 'HACCP (Hazard Analysis and Critical Control Points) adalah sistem jaminan keamanan pangan yang mengidentifikasi, mengevaluasi, dan mengendalikan bahaya yang signifikan terhadap keamanan pangan.',
            'manfaat' => ['Jaminan keamanan produk pangan', 'Persyaratan ekspor pangan', 'Kepercayaan retailer & distributor', 'Mencegah kontaminasi produk', 'Kepatuhan BPOM & regulasi pangan'],
            'tahapan' => ['Konsultasi awal', 'Pembentukan Tim HACCP', 'Deskripsi Produk & Diagram Alir', 'Analisis Bahaya', 'Penetapan CCP', 'Implementasi', 'Sertifikasi'],
        ];
        return view('layanan.iso.haccp', compact('data'));
    }

    /*
    |----------------------------------------------------------------------
    | Paket Bundle ISO — masing-masing tipe punya view tersendiri
    | View path: resources/views/layanan/iso/bundle-{tipe}.blade.php
    |   - bundle-non-akreditasi.blade.php
    |   - bundle-akreditasi-internasional.blade.php
    |   - bundle-akreditasi-kan.blade.php
    |----------------------------------------------------------------------
    */
    public function isoBundle($tipe)
    {
        $list = $this->bundleData();
        if (!isset($list[$tipe]))
            abort(404);
        $bundle = $list[$tipe];

        // Setiap tipe bundle memiliki file view-nya sendiri
        return view('layanan.iso.bundle-' . $tipe, compact('bundle'));
    }

    /*
    |----------------------------------------------------------------------
    | Sertifikasi Badan Usaha
    |----------------------------------------------------------------------
    */
    public function smk3()
    {
        $data = [
            'title' => 'Sertifikasi SMK3 Kemnaker',
            'breadcrumb' => 'SMK3',
            'kategori' => 'Sertifikasi Badan Usaha',
            'icon' => 'fa-hard-hat',
            'deskripsi' => 'SMK3 (Sistem Manajemen Keselamatan dan Kesehatan Kerja) adalah kewajiban bagi perusahaan dengan ≥100 karyawan atau tingkat bahaya tinggi, sesuai PP No. 50 Tahun 2012.',
            'manfaat' => ['Wajib untuk perusahaan ≥100 karyawan', 'Syarat tender pemerintah', 'Pengurangan kecelakaan kerja', 'Insentif premi BPJS Ketenagakerjaan', 'Perlindungan hukum perusahaan'],
            'tingkat' => ['SMK3 Tingkat Awal (64 kriteria)', 'SMK3 Tingkat Transisi (122 kriteria)', 'SMK3 Tingkat Lanjutan (166 kriteria)'],
        ];
        return view('layanan.badan-usaha.smk3', compact('data'));
    }

    public function sbujk($tipe)
    {
        $config = [
            'pekerjaan-konstruksi' => [
                'title' => 'SBUJK Pekerjaan Konstruksi',
                'breadcrumb' => 'SBUJK Pekerjaan Konstruksi',
                'tipe' => 'pekerjaan-konstruksi',
                'kategori' => 'Sertifikasi Badan Usaha',
                'icon' => 'fa-hammer',
                'deskripsi' => 'Sertifikat Badan Usaha Jasa Konstruksi (SBUJK) Pekerjaan Konstruksi wajib dimiliki oleh perusahaan yang bergerak di bidang pelaksanaan pekerjaan fisik konstruksi.',
                'manfaat' => ['Syarat wajib tender konstruksi', 'Legalitas usaha jasa konstruksi', 'Pengakuan LPJK & PUPR', 'Akses proyek pemerintah', 'Berlaku 3 tahun (dapat diperpanjang)'],
                'view' => 'layanan.badan-usaha.sbujk-pekerjaan-konstruksi',
            ],
            'jasa-konsultan' => [
                'title' => 'SBUJK Jasa Konsultan Konstruksi',
                'breadcrumb' => 'SBUJK Jasa Konsultan Konstruksi',
                'tipe' => 'jasa-konsultan',
                'kategori' => 'Sertifikasi Badan Usaha',
                'icon' => 'fa-drafting-compass',
                'deskripsi' => 'Sertifikat Badan Usaha Jasa Konstruksi (SBUJK) Jasa Konsultan Konstruksi wajib dimiliki oleh perusahaan yang menyediakan layanan konsultansi konstruksi.',
                'manfaat' => ['Legalitas jasa konsultansi konstruksi', 'Syarat tender konsultan pemerintah', 'Pengakuan LPJK & PUPR', 'Membuka peluang proyek perencanaan', 'Berlaku 3 tahun (dapat diperpanjang)'],
                'view' => 'layanan.badan-usaha.sbujk-jasa-konsultan',
            ],
            'terintegrasi' => [
                'title' => 'SBUJK Pekerjaan Konstruksi Terintegrasi',
                'breadcrumb' => 'SBUJK Pekerjaan Konstruksi Terintegrasi',
                'tipe' => 'terintegrasi',
                'kategori' => 'Sertifikasi Badan Usaha',
                'icon' => 'fa-project-diagram',
                'deskripsi' => 'Sertifikat Badan Usaha Jasa Konstruksi (SBUJK) Terintegrasi untuk badan usaha yang menjalankan pekerjaan konstruksi sekaligus merancang dan mengadakan peralatan (EPC).',
                'manfaat' => ['Legalitas proyek EPC skala besar', 'Syarat tender proyek terintegrasi', 'Pengakuan LPJK & PUPR', 'Akses proyek energi & industri', 'Berlaku 3 tahun (dapat diperpanjang)'],
                'view' => 'layanan.badan-usaha.sbujk-jasa-konstruksi-terintegrasi',
            ],
        ];

        if (!isset($config[$tipe]))
            abort(404);

        $data = $config[$tipe];
        $view = $data['view'];

        return view($view, compact('data'));
    }

    public function riksaUji()
    {
        $data = [
            'title' => 'Riksa Uji K3',
            'breadcrumb' => 'Riksa Uji K3',
            'kategori' => 'Sertifikasi Badan Usaha',
            'icon' => 'fa-tools',
            'deskripsi' => 'Riksa Uji K3 adalah pemeriksaan dan pengujian kelaikan operasi peralatan/instalasi kerja sesuai peraturan Kemnaker RI. Wajib dilakukan secara berkala untuk menjamin keselamatan operasional.',
            'jenis' => ['Pesawat Uap & Bejana Tekan', 'Pesawat Angkat & Angkut (Crane, Forklift)', 'Instalasi Listrik', 'Instalasi Petir', 'Instalasi Pemadam Kebakaran', 'Gondola & Lift'],
            'manfaat' => ['Legalitas operasional peralatan', 'Kepatuhan Kemnaker RI', 'Mencegah kecelakaan kerja', 'Syarat izin operasi', 'Bukti keandalan peralatan'],
        ];
        return view('layanan.badan-usaha.riksa-uji', compact('data'));
    }

    public function slo()
    {
        $data = [
            'title' => 'Sertifikat Laik Operasi (SLO) DJK',
            'breadcrumb' => 'SLO DJK',
            'kategori' => 'Sertifikasi Badan Usaha',
            'icon' => 'fa-bolt',
            'deskripsi' => 'Sertifikat Laik Operasi (SLO) dari Direktorat Jenderal Ketenagalistrikan (DJK) adalah dokumen wajib sebagai bukti bahwa instalasi listrik telah memenuhi standar keselamatan ketenagalistrikan.',
            'manfaat' => ['Wajib untuk instalasi ≥25.000 VA', 'Persyaratan sambungan PLN', 'Kepatuhan UU Ketenagalistrikan', 'Jaminan keamanan instalasi', 'Mencegah kebakaran akibat listrik'],
            'jenis' => ['SLO Instalasi Pemanfaatan Tegangan Rendah', 'SLO Instalasi Pembangkit', 'SLO Instalasi Distribusi'],
        ];
        return view('layanan.badan-usaha.slo', compact('data'));
    }

    public function halal()
    {
        $data = [
            'title' => 'Sertifikat Halal',
            'breadcrumb' => 'Sertifikat Halal',
            'kategori' => 'Sertifikasi Badan Usaha',
            'icon' => 'fa-moon',
            'deskripsi' => 'Sertifikat Halal dari BPJPH (Badan Penyelenggara Jaminan Produk Halal) adalah kewajiban bagi pelaku usaha makanan, minuman, dan produk lainnya sesuai UU No. 33 Tahun 2014.',
            'manfaat' => ['Kewajiban hukum produk pangan', 'Kepercayaan konsumen muslim', 'Akses pasar halal global', 'Label halal resmi MUI/BPJPH', 'Meningkatkan daya saing produk'],
            'jalur' => ['Jalur Reguler (melalui LPH)', 'Jalur Self Declare (UMK)'],
        ];
        return view('layanan.badan-usaha.halal', compact('data'));
    }

    public function slhs()
    {
        $data = [
            'title' => 'Sertifikasi SLHS',
            'breadcrumb' => 'SLHS',
            'kategori' => 'Sertifikasi Badan Usaha',
            'icon' => 'fa-award',
            'deskripsi' => 'Sertifikat Laik Higiene Sanitasi (SLHS) adalah sertifikat wajib bagi pelaku usaha jasa boga, restoran, dan depot air minum yang diterbitkan oleh Dinas Kesehatan setempat.',
            'manfaat' => ['Legalitas usaha jasa boga', 'Persyaratan operasional restoran', 'Kepatuhan regulasi kesehatan', 'Kepercayaan konsumen', 'Syarat perpanjangan izin usaha'],
        ];
        return view('layanan.badan-usaha.slhs', compact('data'));
    }

    public function nkv()
    {
        $data = [
            'title' => 'Sertifikasi NKV',
            'breadcrumb' => 'NKV',
            'kategori' => 'Sertifikasi Badan Usaha',
            'icon' => 'fa-check-circle',
            'deskripsi' => 'Nomor Kontrol Veteriner (NKV) adalah sertifikat jaminan higiene–sanitasi yang wajib dimiliki unit usaha produk hewan (RPH, rumah potong unggas, cold storage, dll) dari Dinas Peternakan.',
            'manfaat' => ['Wajib untuk usaha produk hewan', 'Jaminan keamanan produk hewan', 'Kepatuhan Kementan RI', 'Persyaratan distribusi produk hewan', 'Kepercayaan mitra & retailer'],
        ];
        return view('layanan.badan-usaha.nkv', compact('data'));
    }

    /*
    |----------------------------------------------------------------------
    | Izin Usaha
    |----------------------------------------------------------------------
    */
    public function akuntanPublik()
    {
        $data = [
            'title' => 'Izin Akuntan Publik',
            'breadcrumb' => 'Akuntan Publik',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-calculator',
            'deskripsi' => 'Layanan pengurusan izin Akuntan Publik dari Pusat Pembinaan Profesi Keuangan (PPPK) Kemenkeu RI, termasuk pendirian Kantor Akuntan Publik (KAP).',
            'manfaat' => ['Legalitas profesi akuntan publik', 'Izin audit laporan keuangan', 'Persyaratan KAP resmi', 'Kepatuhan OJK & Kemenkeu', 'Kepercayaan klien korporat'],
        ];
        return view('layanan.izin-usaha.akuntan-publik', compact('data'));
    }

    public function pkp()
    {
        $data = [
            'title' => 'Pengurusan PKP (Pengusaha Kena Pajak)',
            'breadcrumb' => 'Pengurusan PKP',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-receipt',
            'deskripsi' => 'PKP (Pengusaha Kena Pajak) wajib dimiliki oleh perusahaan dengan omzet ≥Rp 4,8 miliar per tahun. Kami membantu proses pengukuhan PKP di KPP secara cepat dan tepat.',
            'manfaat' => ['Dapat menerbitkan Faktur Pajak', 'Kredit pajak masukan (PPN)', 'Kepercayaan mitra bisnis korporat', 'Persyaratan vendor perusahaan besar', 'Kepatuhan perpajakan'],
        ];
        return view('layanan.izin-usaha.pkp', compact('data'));
    }

    public function lkpm()
    {
        $data = [
            'title' => 'LKPM (Laporan Kegiatan Penanaman Modal)',
            'breadcrumb' => 'LKPM',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-chart-line',
            'deskripsi' => 'LKPM adalah laporan berkala yang wajib disampaikan oleh pelaku usaha kepada BKPM/DPMPTSP mengenai perkembangan realisasi investasi. Kami mengurus pelaporan LKPM secara akurat dan tepat waktu.',
            'manfaat' => ['Kepatuhan kewajiban pelaporan BKPM', 'Menghindari sanksi administrasi', 'Pemantauan realisasi investasi', 'Syarat perpanjangan izin usaha', 'Kemudahan akses insentif investasi'],
            'periode' => ['Triwulanan (untuk usaha menengah & besar)', 'Semesteran (untuk usaha kecil)'],
        ];
        return view('layanan.izin-usaha.lkpm', compact('data'));
    }

    public function wlkp()
    {
        $data = [
            'title' => 'WLKP (Wajib Lapor Ketenagakerjaan Perusahaan)',
            'breadcrumb' => 'WLKP',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-users',
            'deskripsi' => 'WLKP adalah kewajiban setiap perusahaan untuk mendaftarkan dan melaporkan data ketenagakerjaan ke Dinas Tenaga Kerja sesuai UU No. 7 Tahun 1981.',
            'manfaat' => ['Kepatuhan UU Ketenagakerjaan', 'Menghindari sanksi pidana', 'Syarat keikutsertaan tender', 'Bukti legalitas ketenagakerjaan', 'Kemudahan akses layanan Disnaker'],
        ];
        return view('layanan.izin-usaha.wlkp', compact('data'));
    }

    public function eSimpan()
    {
        $data = [
            'title' => 'Pengisian Aplikasi E-SIMPAN',
            'breadcrumb' => 'E-SIMPAN',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-database',
            'deskripsi' => 'E-SIMPAN (Sistem Informasi Manajemen Perencanaan, Pengawasan, dan Pengelolaan Anggaran Negara) adalah aplikasi pelaporan wajib untuk perusahaan yang terlibat proyek pemerintah.',
            'manfaat' => ['Kepatuhan pelaporan proyek pemerintah', 'Syarat pencairan anggaran', 'Transparansi laporan keuangan proyek', 'Menghindari sanksi administrasi', 'Kemudahan monitoring proyek'],
        ];
        return view('layanan.izin-usaha.e-simpan', compact('data'));
    }

    public function simpk()
    {
        $data = [
            'title' => 'Pengisian Aplikasi SIMPK',
            'breadcrumb' => 'SIMPK',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-laptop-code',
            'deskripsi' => 'SIMPK (Sistem Informasi Manajemen Pengawasan Konstruksi) adalah sistem pelaporan berbasis online untuk penyedia jasa konstruksi yang mengerjakan proyek pemerintah.',
            'manfaat' => ['Kepatuhan pelaporan konstruksi', 'Syarat pembayaran termin proyek', 'Dokumentasi progres pekerjaan', 'Transparansi data konstruksi', 'Menghindari sanksi PUPR'],
        ];
        return view('layanan.izin-usaha.simpk', compact('data'));
    }

    public function p2k3()
    {
        $data = [
            'title' => 'Pengurusan P2K3',
            'breadcrumb' => 'P2K3',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-user-shield',
            'deskripsi' => 'P2K3 (Panitia Pembina Keselamatan dan Kesehatan Kerja) adalah badan pembantu di perusahaan yang wajib dibentuk oleh perusahaan dengan ≥100 karyawan atau risiko bahaya tinggi.',
            'manfaat' => ['Kewajiban PP No. 50 Tahun 2012', 'Syarat penerapan SMK3', 'Mengurangi kecelakaan kerja', 'Forum komunikasi K3', 'Kepatuhan Disnaker'],
        ];
        return view('layanan.izin-usaha.p2k3', compact('data'));
    }

    public function paketSmk3P2k3()
    {
        $data = [
            'title' => 'Paket SMK3 + P2K3 + Ahli K3 Umum',
            'breadcrumb' => 'Paket SMK3+P2K3',
            'kategori' => 'Izin Usaha',
            'icon' => 'fa-box-open',
            'deskripsi' => 'Paket lengkap penerapan K3 perusahaan: Sertifikasi SMK3, pembentukan P2K3, dan pelatihan Ahli K3 Umum dalam satu paket terpadu dengan harga lebih hemat.',
            'termasuk' => ['Sertifikasi SMK3 Kemnaker', 'Pengurusan & penetapan P2K3', 'Pelatihan Ahli K3 Umum (Kemnaker)', 'Dokumen SMK3 lengkap', 'Pendampingan audit SMK3'],
        ];
        return view('layanan.izin-usaha.paket-smk3-p2k3', compact('data'));
    }

    /*
    |----------------------------------------------------------------------
    | Sertifikat Kompetensi Kerja
    |----------------------------------------------------------------------
    */
    public function tourLeader()
    {
        $data = [
            'title' => 'Sertifikasi Tour Leader',
            'breadcrumb' => 'Tour Leader',
            'kategori' => 'Sertifikat Kompetensi Kerja',
            'icon' => 'fa-map-marked-alt',
            'deskripsi' => 'Sertifikasi kompetensi Tour Leader / Pramuwisata dari BNSP melalui LSP Pariwisata. Wajib dimiliki oleh pemandu wisata profesional sesuai regulasi Kemenparekraf.',
            'manfaat' => ['Pengakuan kompetensi resmi BNSP', 'Persyaratan kerja di agen wisata', 'Meningkatkan profesionalisme', 'Akses pasar pariwisata internasional', 'Berlaku 3 tahun'],
        ];
        return view('layanan.kompetensi.tour-leader', compact('data'));
    }

    public function skk()
    {
        $data = [
            'title' => 'SKK Konstruksi',
            'breadcrumb' => 'SKK Konstruksi',
            'kategori' => 'Sertifikat Kompetensi Kerja',
            'icon' => 'fa-drafting-compass',
            'deskripsi' => 'SKK (Sertifikat Kompetensi Kerja) Konstruksi dari LPJK/BNSP adalah sertifikat wajib bagi tenaga ahli dan terampil yang bekerja di sektor konstruksi sesuai UU No. 2 Tahun 2017.',
            'manfaat' => ['Wajib untuk tenaga kerja konstruksi', 'Persyaratan pengajuan SBUJK', 'Pengakuan kompetensi LPJK', 'Syarat tender konstruksi', 'Berlaku 5 tahun'],
            'jenjang' => ['Operator (Jenjang 1–4)', 'Teknisi/Analis (Jenjang 4–6)', 'Ahli (Jenjang 7–9)'],
        ];
        return view('layanan.kompetensi.skk', compact('data'));
    }

    public function hsp()
    {
        $data = [
            'title' => 'Sertifikat HSP (Higiene Sanitasi Pangan)',
            'breadcrumb' => 'Sertifikat HSP',
            'kategori' => 'Sertifikat Kompetensi Kerja',
            'icon' => 'fa-utensils',
            'deskripsi' => 'Sertifikat Higiene Sanitasi Pangan (HSP) wajib dimiliki oleh pengelola/penjamah makanan di usaha jasa boga, katering, dan restoran sesuai Permenkes No. 14 Tahun 2021.',
            'manfaat' => ['Kewajiban Permenkes', 'Bukti kompetensi penjamah pangan', 'Persyaratan SLHS', 'Kepercayaan konsumen', 'Kepatuhan Dinas Kesehatan'],
        ];
        return view('layanan.kompetensi.hsp', compact('data'));
    }

    public function chef()
    {
        $data = [
            'title' => 'Sertifikasi Chef (Juru Masak)',
            'breadcrumb' => 'Sertifikasi Chef',
            'kategori' => 'Sertifikat Kompetensi Kerja',
            'icon' => 'fa-concierge-bell',
            'deskripsi' => 'Sertifikasi kompetensi Chef/Juru Masak dari BNSP melalui LSP Pariwisata & Pangan. Meningkatkan pengakuan profesional dan membuka peluang karir di industri kuliner nasional maupun internasional.',
            'manfaat' => ['Pengakuan kompetensi resmi BNSP', 'Peluang kerja di hotel & restoran bintang', 'Meningkatkan value profesional', 'Persyaratan industri kuliner formal', 'Berlaku 3 tahun'],
            'jenjang' => ['Junior Chef (Cook)', 'Chef de Partie', 'Sous Chef', 'Executive Chef'],
        ];
        return view('layanan.kompetensi.chef', compact('data'));
    }

    /*
    |----------------------------------------------------------------------
    | Pelatihan
    |----------------------------------------------------------------------
    */
    public function pelatihanK3()
    {
        $data = [
            'title' => 'Pelatihan K3 Kemnaker',
            'breadcrumb' => 'Pelatihan K3',
            'kategori' => 'Pelatihan',
            'icon' => 'fa-chalkboard-teacher',
            'deskripsi' => 'Program pelatihan Keselamatan dan Kesehatan Kerja (K3) yang diselenggarakan sesuai standar Kementerian Ketenagakerjaan RI. Materi lengkap dan praktis untuk praktisi K3.',
            'program' => ['Pelatihan Ahli K3 Umum', 'Pelatihan K3 Kimia', 'Pelatihan K3 Listrik', 'Pelatihan K3 Konstruksi', 'Pelatihan K3 Kebakaran', 'Pelatihan Hiperkes'],
            'manfaat' => ['Sertifikat Kemnaker RI', 'Materi sesuai standar nasional', 'Instruktur berpengalaman', 'Studi kasus nyata', 'Jaringan profesional K3'],
        ];
        return view('layanan.pelatihan.pelatihan-k3', compact('data'));
    }

    public function ahliK3()
    {
        $data = [
            'title' => 'Pelatihan Ahli K3 Umum Kemnaker',
            'breadcrumb' => 'Ahli K3 Umum',
            'kategori' => 'Pelatihan',
            'icon' => 'fa-user-graduate',
            'deskripsi' => 'Pelatihan Ahli K3 Umum adalah program wajib untuk mendapatkan sertifikat dan SKP Ahli K3 Umum dari Kementerian Ketenagakerjaan RI. Wajib dimiliki perusahaan dengan ≥100 karyawan.',
            'syarat' => ['Pendidikan min. D3/S1 semua jurusan', 'Usia min. 18 tahun', 'Sehat jasmani & rohani', 'Bersedia mengikuti seluruh sesi'],
            'durasi' => '12 hari efektif (termasuk ujian)',
            'manfaat' => ['SKP Ahli K3 Umum Kemnaker', 'Sertifikat pelatihan resmi', 'Kompetensi pengelolaan K3', 'Syarat pembentukan P2K3', 'Nilai plus untuk karir'],
        ];
        return view('layanan.pelatihan.ahli-k3', compact('data'));
    }

    public function auditorSmk3()
    {
        $data = [
            'title' => 'Pelatihan Auditor SMK3',
            'breadcrumb' => 'Auditor SMK3',
            'kategori' => 'Pelatihan',
            'icon' => 'fa-search',
            'deskripsi' => 'Pelatihan Auditor SMK3 Internal/Eksternal untuk memenuhi kebutuhan auditor K3 yang kompeten sesuai PP No. 50 Tahun 2012. Peserta akan mampu melaksanakan audit SMK3 secara mandiri.',
            'syarat' => ['Sudah memiliki sertifikat Ahli K3 Umum', 'Pengalaman di bidang K3 min. 1 tahun', 'Pendidikan min. D3'],
            'manfaat' => ['Kompetensi audit SMK3', 'Sertifikat Auditor SMK3', 'Kebutuhan tinggi di industri', 'Peluang konsultan K3', 'Nilai lebih untuk karir K3'],
        ];
        return view('layanan.pelatihan.auditor-smk3', compact('data'));
    }

    public function ahliK3Bnsp()
    {
        $data = [
            'title' => 'Pelatihan Ahli K3 Umum – BNSP',
            'breadcrumb' => 'Ahli K3 BNSP',
            'kategori' => 'Pelatihan',
            'icon' => 'fa-id-badge',
            'deskripsi' => 'Sertifikasi Ahli K3 Umum melalui jalur BNSP (Badan Nasional Sertifikasi Profesi). Diakui secara nasional dan internasional, cocok untuk tenaga K3 yang ingin pengakuan kompetensi lebih luas.',
            'manfaat' => ['Sertifikat BNSP berstandar internasional', 'Diakui di seluruh sektor industri', 'Berbeda dengan jalur Kemnaker', 'Memperkuat profil profesional', 'Berlaku 3 tahun'],
        ];
        return view('layanan.pelatihan.ahli-k3-bnsp', compact('data'));
    }

    /*
    |----------------------------------------------------------------------
    | Paket Layanan
    |----------------------------------------------------------------------
    */
    public function paketIsoHaccp()
    {
        $data = [
            'title' => 'Paket ISO 45001, 22000 + HACCP',
            'breadcrumb' => 'Paket ISO + HACCP',
            'kategori' => 'Paket Layanan',
            'icon' => 'fa-tags',
            'deskripsi' => 'Paket bundling tiga sertifikasi sekaligus: ISO 45001 (K3), ISO 22000 (Keamanan Pangan), dan HACCP. Ideal untuk perusahaan di industri pangan yang membutuhkan standar K3 dan keamanan pangan secara bersamaan.',
            'termasuk' => ['Sertifikasi ISO 45001:2018', 'Sertifikasi ISO 22000:2018', 'Sertifikasi HACCP', 'Dokumen sistem terintegrasi', 'Pelatihan awareness ketiga standar', 'Pendampingan hingga sertifikat terbit'],
            'cocok' => ['Industri makanan & minuman', 'Jasa katering & food service', 'Distributor & gudang pangan', 'Hotel & restoran berskala besar'],
        ];
        return view('layanan.paket.iso-haccp', compact('data'));
    }

    /*
    |----------------------------------------------------------------------
    | Layanan Dokumen
    |----------------------------------------------------------------------
    */
    public function dokumenCsms()
    {
        $data = [
            'title' => 'Pembuatan Dokumen CSMS',
            'breadcrumb' => 'Dokumen CSMS',
            'kategori' => 'Layanan Dokumen',
            'icon' => 'fa-file-contract',
            'deskripsi' => 'CSMS (Contractor Safety Management System) adalah sistem manajemen K3 untuk kontraktor yang menjadi persyaratan wajib vendor/mitra kerja di perusahaan migas, pertambangan, dan manufaktur besar.',
            'manfaat' => ['Persyaratan vendor migas & tambang', 'Standar K3 kontraktor terstruktur', 'Meningkatkan peluang kontrak', 'Bukti komitmen K3 perusahaan', 'Sesuai standar internasional'],
            'dokumen' => ['Manual CSMS', 'Prosedur Seleksi Kontraktor', 'Form Evaluasi K3', 'Rencana K3 Kontrak', 'Dokumen Pra-Kualifikasi'],
        ];
        return view('layanan.dokumen.csms', compact('data'));
    }

    public function dokumenSmap()
    {
        $data = [
            'title' => 'Pembuatan Dokumen SMAP',
            'breadcrumb' => 'Dokumen SMAP',
            'kategori' => 'Layanan Dokumen',
            'icon' => 'fa-file-shield',
            'deskripsi' => 'SMAP (Sistem Manajemen Anti Penyuapan) adalah dokumen sistem yang menjadi dasar penerapan ISO 37001. Kami menyusun dokumentasi SMAP yang komprehensif dan siap diaudit.',
            'dokumen' => ['Kebijakan Anti Penyuapan', 'Manual SMAP', 'Prosedur Due Diligence', 'Register Risiko Suap', 'Kode Etik & Perilaku', 'Prosedur Pelaporan Pelanggaran'],
            'manfaat' => ['Dasar implementasi ISO 37001', 'Bukti kepatuhan GCG', 'Persyaratan tender BUMN tertentu', 'Mitigasi risiko korupsi', 'Membangun budaya integritas'],
        ];
        return view('layanan.dokumen.smap', compact('data'));
    }

    public function penyeliaHalal()
    {
        $data = [
            'title' => 'Sertifikat Penyelia Halal',
            'breadcrumb' => 'Penyelia Halal',
            'kategori' => 'Layanan Dokumen',
            'icon' => 'fa-user-check',
            'deskripsi' => 'Penyelia Halal adalah personel wajib yang harus dimiliki oleh setiap pelaku usaha yang mengajukan sertifikasi halal. Kami membantu pelatihan dan pengurusan sertifikat Penyelia Halal resmi dari BPJPH.',
            'manfaat' => ['Persyaratan wajib sertifikasi halal', 'Pengawas proses produk halal internal', 'Kompetensi halal diakui BPJPH', 'Meningkatkan kepercayaan audit halal', 'Sertifikat resmi BPJPH/MUI'],
            'syarat' => ['Beragama Islam', 'Pendidikan min. SMA/sederajat', 'Mengikuti pelatihan Penyelia Halal', 'Lulus ujian kompetensi BPJPH'],
        ];
        return view('layanan.dokumen.penyelia-halal', compact('data'));
    }
}