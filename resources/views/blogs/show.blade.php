@extends('layouts.app')

@section('title', $blog->title . ' – Sertifikatin.com')
@section('meta_description', $blog->excerpt ?? Str::limit(strip_tags($blog->content), 155))

@push('styles')
<style>
.blog-hero {
    background: linear-gradient(135deg, var(--blue-950) 0%, var(--blue-800) 55%, var(--blue-600) 100%);
    position: relative; overflow: hidden; padding: 50px 0 44px;
}
.blog-hero::before {
    content: ''; position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
}
.blog-hero-ring { position: absolute; border-radius: 50%; border: 1px solid rgba(255,255,255,.07); pointer-events: none; }
.blog-hero-ring-1 { width: 500px; height: 500px; top: -200px; right: -100px; }
.blog-hero-ring-2 { width: 700px; height: 700px; top: -300px; right: -200px; }
.blog-hero .container { position: relative; z-index: 1; }
.blog-hero-cat {
    display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.25); border-radius: 999px; padding: 5px 14px;
    font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase;
    color: rgba(255,255,255,.9); margin-bottom: 16px; font-family: 'Plus Jakarta Sans', sans-serif;
}
.blog-hero h1 { font-size: clamp(22px, 3.5vw, 40px); font-weight: 800; color: var(--white); line-height: 1.2; margin-bottom: 16px; max-width: 780px; }
.blog-hero-meta { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
.blog-hero-meta-item { display: flex; align-items: center; gap: 6px; font-size: 13px; color: rgba(255,255,255,.7); }
.blog-hero-meta-item i { font-size: 12px; }

.blog-breadcrumb { background: var(--white); border-bottom: 1px solid var(--gray-200); padding: 12px 0; }
.blog-breadcrumb .crumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--gray-500); flex-wrap: wrap; }
.blog-breadcrumb a { color: var(--gray-500); transition: color .15s; }
.blog-breadcrumb a:hover { color: var(--blue-600); }
.blog-breadcrumb .crumb-sep { color: var(--gray-300); }
.blog-breadcrumb .crumb-current { color: var(--gray-800); font-weight: 600; max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* Layout 2 kolom */
.blog-layout { display: grid; grid-template-columns: 1fr 300px; gap: 32px; align-items: start; }

/* Artikel utama */
.blog-article { background: var(--white); border: 1.5px solid var(--gray-200); border-radius: var(--radius-lg); overflow: hidden; }
.blog-article-featured-img { width: 100%; max-height: 420px; object-fit: cover; display: block; }
.blog-article-body { padding: 36px 40px; }

/* Share strip */
.blog-share-strip { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding-bottom: 20px; margin-bottom: 24px; border-bottom: 1.5px solid var(--gray-100); }
.blog-share-label { font-size: 13px; color: var(--gray-500); font-weight: 600; }
.share-pill { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 999px; text-decoration: none; transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif; }
.share-pill svg { width: 13px; height: 13px; flex-shrink: 0; }
.share-pill.wa { background: #e7faf0; color: #15803d; }
.share-pill.wa:hover { background: #25d366; color: white; }
.share-pill.fb { background: #eff6ff; color: #1877f2; }
.share-pill.fb:hover { background: #1877f2; color: white; }
.share-pill.tw { background: var(--gray-100); color: var(--gray-700); }
.share-pill.tw:hover { background: #111; color: white; }

/* Konten artikel */
.blog-content { font-size: 15px; color: var(--gray-700); line-height: 1.85; }
.blog-content h2 { font-size: 1.35rem; font-weight: 800; color: var(--gray-900); margin-top: 2rem; margin-bottom: 0.75rem; font-family: 'Plus Jakarta Sans', sans-serif; }
.blog-content h3 { font-size: 1.1rem; font-weight: 700; color: var(--gray-800); margin-top: 1.5rem; margin-bottom: 0.5rem; }
.blog-content h4 { font-size: 1rem; font-weight: 700; color: var(--gray-800); margin-top: 1.25rem; margin-bottom: 0.5rem; }
.blog-content p { margin-bottom: 1rem; color: var(--gray-600); line-height: 1.85; font-size: 15px; }
.blog-content ul, .blog-content ol { margin: 0.75rem 0 1rem 1.5rem; }
.blog-content ul li { list-style: disc; margin-bottom: 0.4rem; color: var(--gray-600); font-size: 15px; line-height: 1.75; }
.blog-content ol li { list-style: decimal; margin-bottom: 0.4rem; color: var(--gray-600); font-size: 15px; line-height: 1.75; }
.blog-content a { color: var(--blue-600); text-decoration: underline; }
.blog-content a:hover { color: var(--blue-800); }
.blog-content img { max-width: 100%; border-radius: var(--radius-md); margin: 1.5rem 0; }
.blog-content blockquote {
    border-left: 4px solid var(--blue-400); background: var(--blue-50);
    padding: 14px 20px; border-radius: 0 var(--radius-md) var(--radius-md) 0;
    color: var(--blue-900); font-style: italic; margin: 1.5rem 0;
}
.blog-content table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; font-size: 14px; }
.blog-content th { background: var(--blue-600); color: white; padding: 10px 14px; text-align: left; font-size: 13px; font-weight: 700; }
.blog-content td { padding: 10px 14px; border: 1px solid var(--gray-200); }
.blog-content tr:nth-child(even) td { background: var(--blue-50); }
.blog-content strong { color: var(--gray-900); font-weight: 700; }
.blog-content code { background: var(--gray-100); padding: 2px 6px; border-radius: 4px; font-size: 13px; font-family: monospace; }
.blog-content pre { background: var(--gray-900); color: #e5e7eb; padding: 18px 20px; border-radius: var(--radius-md); overflow-x: auto; margin: 1.5rem 0; font-size: 13px; }
.blog-content hr { border: none; border-top: 1.5px solid var(--gray-200); margin: 2rem 0; }

/* CTA banner dalam artikel */
.blog-cta-banner { background: linear-gradient(135deg, var(--blue-700), var(--blue-900)); border-radius: var(--radius-lg); padding: 28px 32px; margin-top: 40px; text-align: center; }
.blog-cta-banner h3 { font-size: 18px; font-weight: 800; color: var(--white); margin-bottom: 6px; }
.blog-cta-banner p  { font-size: 13.5px; color: rgba(255,255,255,.75); margin-bottom: 18px; line-height: 1.6; }

/* Tombol kembali */
.blog-back-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 32px; font-size: 13.5px; font-weight: 700; color: var(--blue-600); text-decoration: none; font-family: 'Plus Jakarta Sans', sans-serif; transition: gap .15s; }
.blog-back-link:hover { gap: 10px; }

/* Sidebar */
.blog-sidebar { display: flex; flex-direction: column; gap: 20px; position: sticky; top: 80px; }
.sidebar-card { background: var(--white); border: 1.5px solid var(--gray-200); border-radius: var(--radius-lg); overflow: hidden; }
.sidebar-card-header { padding: 14px 18px; border-bottom: 1.5px solid var(--gray-100); font-size: 13px; font-weight: 800; color: var(--gray-900); font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 8px; }
.sidebar-card-header i { color: var(--blue-600); }
.sidebar-card-body { padding: 16px 18px; }

/* Artikel terkait di sidebar */
.related-item { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--gray-100); text-decoration: none; transition: all .15s; }
.related-item:last-child { border-bottom: none; padding-bottom: 0; }
.related-item:hover .related-title { color: var(--blue-600); }
.related-thumb { width: 70px; height: 56px; object-fit: cover; border-radius: var(--radius-sm); flex-shrink: 0; }
.related-title { font-size: 13px; font-weight: 600; color: var(--gray-800); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .15s; margin-bottom: 4px; }
.related-date { font-size: 11px; color: var(--gray-400); }

/* Layanan & Kategori di sidebar */
.layanan-list { display: flex; flex-direction: column; gap: 2px; }
.layanan-list-item { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: var(--radius-sm); font-size: 13px; color: var(--gray-700); text-decoration: none; transition: all .15s; }
.layanan-list-item:hover { background: var(--blue-50); color: var(--blue-700); }
.layanan-list-item i { color: var(--blue-500); font-size: 11px; width: 12px; flex-shrink: 0; }

/* Box konsultasi sidebar */
.konsultasi-box { background: linear-gradient(135deg, var(--blue-700), var(--blue-900)); border-radius: var(--radius-lg); padding: 22px 20px; text-align: center; }
.konsultasi-box h4 { font-size: 15px; font-weight: 800; color: var(--white); margin-bottom: 6px; }
.konsultasi-box p  { font-size: 12.5px; color: rgba(255,255,255,.75); margin-bottom: 16px; line-height: 1.6; }

/* Responsive */
@media (max-width: 1024px) {
    .blog-layout { grid-template-columns: 1fr; }
    .blog-sidebar { position: static; }
}
@media (max-width: 640px) {
    .blog-article-body { padding: 22px 18px; }
    .blog-hero h1 { font-size: 22px; }
    .blog-cta-banner { padding: 22px 18px; }
}
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════
     HERO – Judul Artikel
     ═══════════════════════════════ --}}
<section class="blog-hero">
    <div class="blog-hero-ring blog-hero-ring-1"></div>
    <div class="blog-hero-ring blog-hero-ring-2"></div>
    <div class="container">
               @if($blog->blogCategory)
        <div class="blog-hero-cat"><i class="fas fa-tag"></i> {{ $blog->blogCategory->name }}</div>
        @endif
        <h1>{{ $blog->title }}</h1>
        <div class="blog-hero-meta">
            <span class="blog-hero-meta-item">
                <i class="fas fa-calendar-alt"></i>
                {{ $blog->created_at->translatedFormat('d F Y') }}
            </span>
                      @if($blog->blogCategory)
            <span class="blog-hero-meta-item">
                <i class="fas fa-folder"></i> {{ $blog->blogCategory->name }}
            </span>
            @endif
            <span class="blog-hero-meta-item">
                <i class="fas fa-clock"></i>
                {{ $blog->read_time }} menit baca
            </span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════
     BREADCRUMB
     ═══════════════════════════════ --}}
<div class="blog-breadcrumb">
    <div class="container">
        <div class="crumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="crumb-sep"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
            <a href="{{ route('blogs.index') }}">Blog</a>
            <span class="crumb-sep"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
            <span class="crumb-current" title="{{ $blog->title }}">{{ $blog->title }}</span>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════
     KONTEN UTAMA + SIDEBAR
     ═══════════════════════════════ --}}
<section class="section section-alt">
    <div class="container">
        <div class="blog-layout">

            {{-- ── ARTIKEL ── --}}
            <article class="blog-article">

                {{-- Gambar featured --}}
                <img src="{{ $blog->image_url }}"
                     alt="{{ $blog->title }}"
                     class="blog-article-featured-img"
                     onerror="this.src='https://via.placeholder.com/800x420/2563eb/ffffff?text=Sertifikatin.com'">

                <div class="blog-article-body">

                    {{-- Share strip --}}
                    <div class="blog-share-strip">
                        <span class="blog-share-label"><i class="fas fa-share-alt"></i> Bagikan:</span>
                        <a href="{{ $blog->whatsapp_share_url }}" target="_blank" rel="noopener" class="share-pill wa">
                            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.77 11.77 0 0012 0C5.37 0 .04 6.54 0 13.41a11.82 11.82 0 001.64 6.1L0 24l4.61-1.5a11.92 11.92 0 007.36 2.5h.05c6.63 0 12-5.46 12-12.17a12 12 0 00-3.5-8.35z"/></svg>
                            WhatsApp
                        </a>
                        <a href="{{ $blog->facebook_share_url }}" target="_blank" rel="noopener" class="share-pill fb">
                            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047v-2.66c0-3.025 1.791-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.93-1.956 1.886v2.265h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
                            Facebook
                        </a>
                        <a href="{{ $blog->twitter_share_url }}" target="_blank" rel="noopener" class="share-pill tw">
                            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            Twitter / X
                        </a>
                    </div>

                    {{-- ISI KONTEN ARTIKEL --}}
                    <div class="blog-content">
                        {!! $blog->content !!}
                    </div>

                    {{-- CTA Banner --}}
                    <div class="blog-cta-banner">
                        <h3>Butuh Bantuan Sertifikasi?</h3>
                        <p>Konsultasikan kebutuhan ISO, Ijin Edar, Halal, Pelatihan Profesi, SMK3, perizinan, dan legalitas bisnis Anda bersama tim ahli kami – gratis dan tanpa komitmen.</p>
                        <a href="https://wa.me/628113182829?text={{ urlencode('Halo, saya ingin konsultasi mengenai sertifikasi') }}"
                           target="_blank" rel="noopener" class="btn btn-white btn-lg">
                            <i class="fab fa-whatsapp"></i> Konsultasi Gratis via WhatsApp
                        </a>
                    </div>

                    {{-- Kembali ke daftar --}}
                    <a href="{{ route('blogs.index') }}" class="blog-back-link">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Artikel
                    </a>

                </div>
            </article>

            {{-- ── SIDEBAR ── --}}
            <aside class="blog-sidebar">

                {{-- Konsultasi CTA --}}
                <div class="konsultasi-box">
                    <h4>Konsultasi Gratis</h4>
                    <p>Tim konsultan kami siap membantu urusan sertifikasi dan perizinan Anda sekarang.</p>
                    <a href="https://wa.me/628113182829"
                       target="_blank" rel="noopener"
                       class="btn btn-white" style="width:100%;justify-content:center;">
                        <i class="fab fa-whatsapp"></i> Chat Sekarang
                    </a>
                </div>

                {{-- Artikel Terkait --}}
                @if($relatedBlogs->isNotEmpty())
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <i class="fas fa-newspaper"></i> Artikel Terkait
                    </div>
                    <div class="sidebar-card-body">
                        @foreach($relatedBlogs as $related)
                        <a href="{{ route('blogs.show', $related->slug) }}" class="related-item">
                            <img src="{{ $related->image_url }}"
                                 alt="{{ $related->title }}"
                                 class="related-thumb"
                                 onerror="this.src='https://via.placeholder.com/70x56/2563eb/ffffff?text=Blog'">
                            <div>
                                <div class="related-title">{{ $related->title }}</div>
                                <div class="related-date">
                                    <i class="fas fa-calendar-alt" style="font-size:10px"></i>
                                    {{ $related->created_at->format('d M Y') }}
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Layanan Populer --}}
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <i class="fas fa-star"></i> Layanan Populer
                    </div>
                    <div class="sidebar-card-body" style="padding:10px">
                        <div class="layanan-list">
                            @foreach([
                                ['route' => ['layanan.iso', '9001'],                      'label' => 'Sertifikasi ISO 9001'],
                                ['route' => ['layanan.iso', '45001'],                     'label' => 'Sertifikasi ISO 45001'],
                                ['route' => ['layanan.iso', '14001'],                     'label' => 'Sertifikasi ISO 14001'],
                                ['route' => ['layanan.smk3'],                             'label' => 'Sertifikasi SMK3'],
                                ['route' => ['layanan.pendirian-pt'],                     'label' => 'Pendirian PT'],
                                ['route' => ['layanan.halal'],                            'label' => 'Sertifikat Halal'],
                                ['route' => ['layanan.ahli-k3'],                          'label' => 'Ahli K3 Umum Kemnaker'],
                                ['route' => ['layanan.skk'],                              'label' => 'SKK Konstruksi'],
                                ['route' => ['layanan.sbujk', 'pekerjaan-konstruksi'],   'label' => 'SBUJK Konstruksi'],
                            ] as $svc)
                            <a href="{{ route(...$svc['route']) }}" class="layanan-list-item">
                                <i class="fas fa-chevron-right"></i> {{ $svc['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Kategori Artikel --}}
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <i class="fas fa-tags"></i> Kategori Artikel
                    </div>
                    <div class="sidebar-card-body" style="padding:10px">
                        <div class="layanan-list">
                            @foreach($categories as $kat)
                            <a href="{{ route('blogs.index', ['category' => $kat->slug]) }}"
                               class="layanan-list-item {{ request('category') === $kat->slug ? 'active' : '' }}"
                               style="{{ request('category') === $kat->slug ? 'background:var(--blue-50);color:var(--blue-700);font-weight:700;' : '' }}">
                                <i class="fas fa-folder"></i> {{ $kat->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </aside>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════
     CTA SECTION BAWAH
     ═══════════════════════════════ --}}
<section class="section" id="kontak">
    <div class="container">
        <div class="cta-box">
            <div>
                <h2>Siap Memulai Proses Sertifikasi?</h2>
                <p>Konsultasikan kebutuhan bisnis Anda sekarang. Tim ahli kami siap membantu – gratis dan tanpa komitmen.</p>
            </div>
            <div class="cta-btns">
                <a href="https://wa.me/628113182829"
                   class="btn btn-white btn-lg" target="_blank" rel="noopener">
                    <i class="fab fa-whatsapp"></i> WhatsApp Sekarang
                </a>
                <a href="tel:+628113182829" class="btn btn-ghost btn-lg">
                    <i class="fas fa-phone"></i> Telepon Kami
                </a>
            </div>
        </div>
    </div>
</section>

@endsection