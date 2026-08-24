<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;

// ══════════════════════════════════════════════════
// HALAMAN UTAMA
// ══════════════════════════════════════════════════

Route::get('/', [HomeController::class, 'index'])->name('home');

// ══════════════════════════════════════════════════
// AUTH PUBLIK (User & Admin login lewat sini)
// ══════════════════════════════════════════════════

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [UserAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserAuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout')->middleware('auth');

// ══════════════════════════════════════════════════
// ADMIN PANEL (dilindungi middleware admin)
// ══════════════════════════════════════════════════

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kelola Layanan
    Route::resource('services', AdminServiceController::class)->except(['show']);
    Route::patch('services/{service}/toggle-status', [AdminServiceController::class, 'toggleStatus'])->name('services.toggle');

    // Kelola Kategori ← TAMBAH INI
    Route::resource('categories', AdminCategoryController::class)->except(['show']);


   // Kelola Blog
Route::post('blogs/upload-content-image', [AdminBlogController::class, 'uploadContentImage'])->name('blogs.upload-content-image');
Route::resource('blogs', AdminBlogController::class)->except(['show']);
Route::patch('blogs/{blog}/toggle-status', [AdminBlogController::class, 'toggleStatus'])->name('blogs.toggle');

    // Kelola Kategori Blog (modal-based, seperti Kategori Layanan)
    Route::resource('blog-categories', AdminBlogCategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});

// ══════════════════════════════════════════════════
// REDIRECT URL LAYANAN LAMA → URL BARU
// Tetap pertahankan route lama di bawah
// ══════════════════════════════════════════════════

Route::get('/layanan/iso-bundle/{tipe}', function ($tipe) {
    $map = [
        'non-akreditasi' => 'paket-iso-non-akreditasi',
        'akreditasi-internasional' => 'paket-iso-akreditasi-internasional',
        'akreditasi-kan' => 'paket-iso-akreditasi-kan',
    ];
    $slug = $map[$tipe] ?? 'paket-iso-non-akreditasi';
    return redirect()->route('layanan.show', $slug, 301);
})->name('layanan.iso-bundle');

Route::get('/layanan/sbujk/{tipe}', function ($tipe) {
    $map = [
        'pekerjaan-konstruksi' => 'sbujk-pekerjaan-konstruksi',
        'jasa-konsultan' => 'sbujk-jasa-konsultan',
        'terintegrasi' => 'sbujk-terintegrasi',
    ];
    $slug = $map[$tipe] ?? null;
    return $slug
        ? redirect()->route('layanan.show', $slug, 301)
        : abort(404);
})->name('layanan.sbujk');

Route::get('/layanan/iso/{kode}', function ($kode) {
    $map = [
        '9001' => 'iso-9001',
        '14001' => 'iso-14001',
        '22000' => 'iso-22000',
        '45001' => 'iso-45001',
        '37001' => 'iso-37001',
        '27001' => 'iso-27001',
    ];
    $slug = $map[$kode] ?? null;
    return $slug
        ? redirect()->route('layanan.show', $slug, 301)
        : abort(404);
})->name('layanan.iso');

// ══════════════════════════════════════════════════
// LAYANAN DINAMIS (baru)
// ══════════════════════════════════════════════════

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/layanan/{service:slug}', [LayananController::class, 'show'])->name('layanan.show');

// ══════════════════════════════════════════════════
// ROUTE LAYANAN LAMA (tetap dipertahankan)
// ══════════════════════════════════════════════════

Route::prefix('layanan')->name('layanan.')->group(function () {

    // ── Pendirian Perusahaan ──────────────────────────────────────────
    Route::get('/pendirian-pt', [LayananController::class, 'pendirianPt'])->name('pendirian-pt');
    Route::get('/pendirian-cv', [LayananController::class, 'pendirianCv'])->name('pendirian-cv');
    Route::get('/pendirian-koperasi', [LayananController::class, 'pendirianKoperasi'])->name('pendirian-koperasi');
    Route::get('/pendirian-yayasan', [LayananController::class, 'pendirianYayasan'])->name('pendirian-yayasan');
    Route::get('/pendirian-perkumpulan', [LayananController::class, 'pendirianPerkumpulan'])->name('pendirian-perkumpulan');

    // ── Sertifikasi ISO ───────────────────────────────────────────────
    Route::get('/haccp', [LayananController::class, 'haccp'])->name('haccp');

    // ── Sertifikasi Badan Usaha ───────────────────────────────────────
    Route::get('/smk3', [LayananController::class, 'smk3'])->name('smk3');
    Route::get('/riksa-uji', [LayananController::class, 'riksaUji'])->name('riksa-uji');
    Route::get('/slo', [LayananController::class, 'slo'])->name('slo');
    Route::get('/halal', [LayananController::class, 'halal'])->name('halal');
    Route::get('/slhs', [LayananController::class, 'slhs'])->name('slhs');
    Route::get('/nkv', [LayananController::class, 'nkv'])->name('nkv');

    // ── Izin Usaha ────────────────────────────────────────────────────
    Route::get('/akuntan-publik', [LayananController::class, 'akuntanPublik'])->name('akuntan-publik');
    Route::get('/pkp', [LayananController::class, 'pkp'])->name('pkp');
    Route::get('/lkpm', [LayananController::class, 'lkpm'])->name('lkpm');
    Route::get('/wlkp', [LayananController::class, 'wlkp'])->name('wlkp');
    Route::get('/e-simpan', [LayananController::class, 'eSimpan'])->name('e-simpan');
    Route::get('/simpk', [LayananController::class, 'simpk'])->name('simpk');
    Route::get('/p2k3', [LayananController::class, 'p2k3'])->name('p2k3');
    Route::get('/paket-smk3-p2k3', [LayananController::class, 'paketSmk3P2k3'])->name('paket-smk3-p2k3');

    // ── Sertifikat Kompetensi Kerja ───────────────────────────────────
    Route::get('/tour-leader', [LayananController::class, 'tourLeader'])->name('tour-leader');
    Route::get('/skk', [LayananController::class, 'skk'])->name('skk');
    Route::get('/hsp', [LayananController::class, 'hsp'])->name('hsp');
    Route::get('/chef', [LayananController::class, 'chef'])->name('chef');

    // ── Pelatihan ─────────────────────────────────────────────────────
    Route::get('/pelatihan-k3', [LayananController::class, 'pelatihanK3'])->name('pelatihan-k3');
    Route::get('/ahli-k3', [LayananController::class, 'ahliK3'])->name('ahli-k3');
    Route::get('/auditor-smk3', [LayananController::class, 'auditorSmk3'])->name('auditor-smk3');
    Route::get('/ahli-k3-bnsp', [LayananController::class, 'ahliK3Bnsp'])->name('ahli-k3-bnsp');

    // ── Paket Layanan ─────────────────────────────────────────────────
    Route::get('/paket-iso-haccp', [LayananController::class, 'paketIsoHaccp'])->name('paket-iso-haccp');

    // ── Layanan Dokumen ───────────────────────────────────────────────
    Route::get('/dokumen-csms', [LayananController::class, 'dokumenCsms'])->name('dokumen-csms');
    Route::get('/dokumen-smap', [LayananController::class, 'dokumenSmap'])->name('dokumen-smap');
    Route::get('/penyelia-halal', [LayananController::class, 'penyeliaHalal'])->name('penyelia-halal');
});

// ──────────────────────────────────────────────
// Route Publik Blog
// ──────────────────────────────────────────────
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{blog}', [BlogController::class, 'show'])->name('blogs.show');

// ══════════════════════════════════════════════════
// HALAMAN STATIS
// ══════════════════════════════════════════════════

Route::get('/tentang', fn() => view('pages.tentang'))->name('tentang');
Route::get('/faq', fn() => view('pages.faq'))->name('faq');
Route::get('/privasi', fn() => view('pages.privasi'))->name('privasi');
Route::get('/syarat', fn() => view('pages.syarat'))->name('syarat');
Route::get('/sitemap', fn() => view('pages.sitemap'))->name('sitemap');

// ══════════════════════════════════════════════════
// KONTAK
// ══════════════════════════════════════════════════

Route::get('/kontak', fn() => view('kontak'))->name('kontak');
Route::post('/kontak', fn() => back()->with('success', 'Pesan terkirim!'))->name('kontak.submit');

// ══════════════════════════════════════════════════
// SITEMAP XML (SEO)
// ══════════════════════════════════════════════════

Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap.xml');