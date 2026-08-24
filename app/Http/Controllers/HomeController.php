<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman home.
     */
    public function index(): View
    {
        // ── Hero Data ──────────────────────────────────────────────
        $hero = [
            'since' => '2018',
            'clients' => '2.500+',
            'description' => 'Kami membantu perusahaan Anda mendapatkan sertifikasi ISO, perizinan usaha, dan legalitas bisnis dengan proses cepat, transparan, dan terjangkau.',
        ];

        // ── Stats Bar ──────────────────────────────────────────────
        $stats = [
            ['number' => '2.500', 'suffix' => '+', 'label' => 'Klien Puas Seluruh Indonesia'],
            ['number' => '50', 'suffix' => '+', 'label' => 'Jenis Layanan Tersedia'],
            ['number' => '7', 'suffix' => ' Hari', 'label' => 'Rata-rata Waktu Penyelesaian'],
            ['number' => '98', 'suffix' => '%', 'label' => 'Tingkat Kepuasan Klien'],
        ];

        // ── Partner / Sektor Industri ──────────────────────────────
        $partners = [
            'BUMN',
            'KONSTRUKSI',
            'MANUFAKTUR',
            'KULINER',
            'IT & TEKNOLOGI',
            'PERKEBUNAN',
            'PROPERTI',
        ];

        // ── Layanan Populer (Hero Card) — from DB ──────────────────
        $popularSlugs = ['iso-9001', 'smk3', 'pendirian-pt', 'sertifikat-halal', 'skk-konstruksi', 'sbujk-jasa-konsultan'];
        $popularServices = Service::active()
            ->whereIn('slug', $popularSlugs)
            ->get()
            ->map(fn($s) => [
                'icon' => 'fas ' . ($s->icon ?? 'fa-certificate'),
                'label' => $s->name,
                'url' => route('layanan.show', $s->slug),
            ])
            ->values()
            ->toArray();

        // Fallback jika DB kosong
        if (empty($popularServices)) {
            $popularServices = [
                ['icon' => 'fas fa-certificate', 'label' => 'ISO 9001', 'url' => '#'],
                ['icon' => 'fas fa-hard-hat', 'label' => 'SMK3', 'url' => '#'],
                ['icon' => 'fas fa-building', 'label' => 'Pendirian PT', 'url' => '#'],
                ['icon' => 'fas fa-star-and-crescent', 'label' => 'Halal', 'url' => '#'],
                ['icon' => 'fas fa-hammer', 'label' => 'SKK Konstruksi', 'url' => '#'],
                ['icon' => 'fas fa-file-contract', 'label' => 'SBUJK', 'url' => '#'],
            ];
        }

        // ── Layanan Utama (Card Grid) — grouped by category from DB ─
        $categoryList = [
            'Pendirian Perusahaan' => ['icon' => 'fas fa-building', 'description' => 'Proses cepat dan aman untuk mendirikan badan usaha Anda secara legal di Indonesia.'],
            'Sertifikasi ISO' => ['icon' => 'fas fa-certificate', 'description' => 'Tingkatkan kepercayaan klien dan daya saing bisnis dengan sertifikasi ISO internasional.'],
            'Sertifikasi Badan Usaha' => ['icon' => 'fas fa-hard-hat', 'description' => 'Wajibkan dan lengkapi sertifikat legalitas usaha Anda agar memenuhi regulasi pemerintah.'],
            'Izin Usaha' => ['icon' => 'fas fa-file-alt', 'description' => 'Urus semua izin usaha dan kewajiban pelaporan perusahaan dengan mudah bersama kami.'],
            'Pelatihan' => ['icon' => 'fas fa-user-graduate', 'description' => 'Tingkatkan kompetensi SDM perusahaan dengan pelatihan bersertifikat resmi pemerintah.'],
            'Layanan Dokumen' => ['icon' => 'fas fa-folder-open', 'description' => 'Penyusunan dan pengelolaan dokumen sistem manajemen sesuai standar internasional.'],
        ];
        $layananUtama = [];
        foreach ($categoryList as $catName => $catMeta) {
            $categoryServices = Service::active()
                ->whereHas('category', fn($q) => $q->where('name', $catName))
                ->orderBy('sort_order')
                ->get(['name', 'slug']);

            $items = $categoryServices->pluck('name')->toArray();
            $first = $categoryServices->first();
            $url = $first ? route('layanan.show', $first->slug) : route('layanan.index');

            if (!empty($items)) {
                $layananUtama[] = array_merge($catMeta, [
                    'title' => $catName,
                    'items' => array_slice($items, 0, 4),
                    'url' => $url,
                ]);
            }
        }

        // ── Daftar ISO ─────────────────────────────────────────────
        $isoList = [
            ['code' => 'ISO 9001', 'name' => 'Sistem Manajemen Mutu', 'featured' => false],
            ['code' => 'ISO 14001', 'name' => 'Manajemen Lingkungan', 'featured' => false],
            ['code' => 'ISO 45001', 'name' => 'Keselamatan & Kesehatan Kerja', 'featured' => false],
            ['code' => 'ISO 22000', 'name' => 'Keamanan Pangan & HACCP', 'featured' => false],
            ['code' => 'ISO 27001', 'name' => 'Keamanan Informasi IT', 'featured' => false],
            ['code' => 'ISO 37001', 'name' => 'Sistem Anti Penyuapan', 'featured' => false],
            ['code' => 'Paket Bundle ISO', 'name' => '9001 + 45001 + 14001 – Akreditasi KAN/Internasional', 'featured' => true],
        ];

        // ── Proses Kerja ───────────────────────────────────────────
        $prosesKerja = [
            ['icon' => 'fas fa-comments', 'title' => 'Konsultasi Gratis', 'description' => 'Diskusikan kebutuhan sertifikasi dan perizinan Anda bersama konsultan kami.'],
            ['icon' => 'fas fa-search', 'title' => 'Analisis Kebutuhan', 'description' => 'Tim kami melakukan analisis gap dan menyusun roadmap yang tepat untuk bisnis Anda.'],
            ['icon' => 'fas fa-file-signature', 'title' => 'Penyusunan Dokumen', 'description' => 'Kami siapkan seluruh dokumen yang diperlukan sesuai standar yang berlaku.'],
            ['icon' => 'fas fa-check-double', 'title' => 'Proses & Pengajuan', 'description' => 'Pengajuan ke lembaga terkait dengan monitoring progres secara real-time.'],
            ['icon' => 'fas fa-award', 'title' => 'Sertifikat Terbit', 'description' => 'Sertifikat diterima dan kami bantu untuk proses pemeliharaan dan perpanjangan.'],
        ];

        // ── Keunggulan ─────────────────────────────────────────────
        $keunggulan = [
            ['icon' => 'fas fa-shield-alt', 'title' => 'Legalitas Terjamin', 'description' => 'Semua layanan kami mengacu pada regulasi pemerintah yang berlaku dan diproses melalui jalur resmi.'],
            ['icon' => 'fas fa-bolt', 'title' => 'Proses Cepat', 'description' => 'Dengan pengalaman ribuan kasus, kami tahu cara mempercepat proses tanpa mengorbankan kualitas.'],
            ['icon' => 'fas fa-wallet', 'title' => 'Harga Transparan', 'description' => 'Tidak ada biaya tersembunyi. Anda mendapatkan penawaran lengkap sebelum memulai proses apapun.'],
            ['icon' => 'fas fa-headset', 'title' => 'Support Penuh', 'description' => 'Tim konsultan kami siap mendampingi Anda dari awal konsultasi hingga sertifikat berhasil diterbitkan.'],
        ];

        // ── Testimoni ──────────────────────────────────────────────
        $testimonials = [
            [
                'rating' => 5,
                'text' => 'Proses ISO 9001 perusahaan kami selesai kurang dari 2 bulan. Tim sertifikatin.com sangat profesional dan selalu update progress. Sangat direkomendasikan!',
                'initials' => 'BW',
                'name' => 'Budi Wirawan',
                'role' => 'Direktur Operasional, PT Maju Bersama',
                'avatar_color' => '#2563eb',
            ],
            [
                'rating' => 5,
                'text' => 'Kami berhasil mendapatkan sertifikat halal untuk 3 produk sekaligus. Prosesnya mudah, tim selalu responsif, dan harganya sangat reasonable.',
                'initials' => 'SR',
                'name' => 'Siti Rahayu',
                'role' => 'Owner, Dapur Nusantara Food',
                'avatar_color' => '#3b82f6',
            ],
            [
                'rating' => 5,
                'text' => 'SMK3 dan P2K3 selesai bersamaan. Konsultan kami sangat berpengalaman, dokumen sudah disiapkan semua. Kami tinggal audit saja. Luar biasa!',
                'initials' => 'AP',
                'name' => 'Ahmad Prasetyo',
                'role' => 'HSE Manager, PT Konstruksi Andalan',
                'avatar_color' => '#1e40af',
            ],
        ];

        return view('pages.home', compact(
            'hero',
            'stats',
            'partners',
            'popularServices',
            'layananUtama',
            'isoList',
            'prosesKerja',
            'keunggulan',
            'testimonials',
        ));
    }
}