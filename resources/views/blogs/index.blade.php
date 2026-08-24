@extends('layouts.app')

@section('title', 'Blog & Artikel – Sertifikatin.com')
@section('meta_description', 'Artikel terbaru seputar sertifikasi ISO, perizinan usaha, SMK3, dan legalitas bisnis di Indonesia.')

@push('styles')
<style>
.blog-hero {
    background: linear-gradient(135deg, var(--blue-950) 0%, var(--blue-800) 55%, var(--blue-600) 100%);
    position: relative; overflow: hidden; padding: 70px 0 60px;
}
.blog-hero::before {
    content: ''; position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
}
.blog-hero-ring { position: absolute; border-radius: 50%; border: 1px solid rgba(255,255,255,.07); pointer-events: none; }
.blog-hero-ring-1 { width: 500px; height: 500px; top: -200px; right: -100px; }
.blog-hero-ring-2 { width: 700px; height: 700px; top: -300px; right: -200px; }
.blog-hero .container { position: relative; z-index: 1; text-align: center; }
.blog-hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.25);
    border-radius: 999px; padding: 6px 16px; font-size: 13px;
    color: rgba(255,255,255,.9); margin-bottom: 18px;
}
.blog-hero-badge .dot {
    width: 7px; height: 7px; border-radius: 50%; background: #4ade80; flex-shrink: 0;
    animation: pulse 2s infinite;
}
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.6;transform:scale(1.3)} }
.blog-hero h1 { font-size: clamp(28px, 4vw, 46px); font-weight: 800; color: var(--white); line-height: 1.15; margin-bottom: 16px; }
.blog-hero h1 em { font-style: normal; color: var(--accent); }
.blog-hero p { font-size: 15px; color: rgba(255,255,255,.75); margin-bottom: 28px; max-width: 500px; margin-left: auto; margin-right: auto; line-height: 1.7; }
.blog-search-wrap { max-width: 520px; margin: 0 auto; display: flex; gap: 10px; }
.blog-search-wrap input {
    flex: 1; padding: 12px 18px; border-radius: var(--radius-md);
    border: 1.5px solid rgba(255,255,255,.25); background: rgba(255,255,255,.12);
    color: var(--white); font-size: 14px; backdrop-filter: blur(8px);
    outline: none; transition: border-color .2s; font-family: inherit;
}
.blog-search-wrap input::placeholder { color: rgba(255,255,255,.55); }
.blog-search-wrap input:focus { border-color: var(--accent); }

.blog-breadcrumb { background: var(--white); border-bottom: 1px solid var(--gray-200); padding: 12px 0; }
.blog-breadcrumb .crumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--gray-500); }
.blog-breadcrumb a { color: var(--gray-500); transition: color .15s; }
.blog-breadcrumb a:hover { color: var(--blue-600); }
.blog-breadcrumb .crumb-sep { color: var(--gray-300); }
.blog-breadcrumb .crumb-current { color: var(--gray-800); font-weight: 600; }

.category-filter { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 32px; }
.cat-btn {
    display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600;
    letter-spacing: .04em; text-transform: uppercase; padding: 6px 16px; border-radius: 999px;
    border: 1.5px solid var(--gray-200); background: var(--white); color: var(--gray-600);
    cursor: pointer; transition: all .2s; font-family: 'Plus Jakarta Sans', sans-serif; text-decoration: none;
}
.cat-btn:hover  { border-color: var(--blue-400); color: var(--blue-600); background: var(--blue-50); }
.cat-btn.active { border-color: var(--blue-600); background: var(--blue-600); color: var(--white); }

.blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.blog-card {
    background: var(--white); border: 1.5px solid var(--gray-200); border-radius: var(--radius-lg);
    overflow: hidden; display: flex; flex-direction: column; transition: all .22s; cursor: pointer;
}
.blog-card:hover { border-color: var(--blue-300); box-shadow: var(--shadow-blue); transform: translateY(-4px); }
.blog-card-img { width: 100%; height: 200px; object-fit: cover; display: block; transition: transform .3s; }
.blog-card:hover .blog-card-img { transform: scale(1.03); }
.blog-card-img-wrap { overflow: hidden; }
.blog-card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
.blog-card-meta { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
.blog-cat-badge {
    display: inline-block; font-size: 10.5px; font-weight: 700; letter-spacing: .05em;
    text-transform: uppercase; padding: 3px 10px; border-radius: 999px;
    background: var(--blue-100); color: var(--blue-700); font-family: 'Plus Jakarta Sans', sans-serif;
}
.blog-date { font-size: 12px; color: var(--gray-400); display: flex; align-items: center; gap: 4px; }
.blog-card-title {
    font-size: 15px; font-weight: 700; color: var(--gray-900); margin-bottom: 8px; line-height: 1.45;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.blog-card-title a { color: inherit; text-decoration: none; transition: color .15s; }
.blog-card:hover .blog-card-title a { color: var(--blue-600); }
.blog-card-excerpt {
    font-size: 13px; color: var(--gray-600); line-height: 1.65; margin-bottom: 16px;
    display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; flex: 1;
}
.blog-card-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding-top: 14px; border-top: 1px solid var(--gray-100); margin-top: auto;
}
.blog-read-more {
    display: inline-flex; align-items: center; gap: 5px; font-size: 13px; font-weight: 700;
    color: var(--blue-600); font-family: 'Plus Jakarta Sans', sans-serif; text-decoration: none; transition: gap .15s;
}
.blog-card:hover .blog-read-more { gap: 9px; }
.blog-share-btns { display: flex; align-items: center; gap: 8px; }
.blog-share-btn {
    width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
    background: var(--gray-100); color: var(--gray-500); transition: all .2s; text-decoration: none;
}
.blog-share-btn:hover { transform: scale(1.15); }
.blog-share-btn.wa:hover { background: #25d366; color: white; }
.blog-share-btn.fb:hover { background: #1877f2; color: white; }
.blog-share-btn.tw:hover { background: #111; color: white; }
.blog-share-btn svg { width: 13px; height: 13px; }

.blog-empty { text-align: center; padding: 80px 20px; grid-column: 1 / -1; }
.blog-empty-icon {
    width: 80px; height: 80px; border-radius: 50%; background: var(--blue-50);
    display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px; color: var(--blue-300);
}
.blog-empty h3 { font-size: 18px; font-weight: 700; color: var(--gray-700); margin-bottom: 8px; }
.blog-empty p  { font-size: 14px; color: var(--gray-500); margin-bottom: 20px; }

/* =============================================
   PAGINATION – rata kanan, rapi
   ============================================= */
.blog-pagination {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    margin-top: 40px;
}

.pagination-nav {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Base tombol */
.page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 10px;
    border-radius: var(--radius-md, 8px);
    border: 1.5px solid var(--gray-200);
    background: var(--white);
    color: var(--gray-600);
    font-size: 13px;
    font-weight: 600;
    font-family: 'Plus Jakarta Sans', sans-serif;
    text-decoration: none;
    transition: all .2s;
    cursor: pointer;
    line-height: 1;
}

/* Hover */
.page-btn:hover:not(.active):not(.disabled):not(.dots) {
    border-color: var(--blue-400);
    color: var(--blue-600);
    background: var(--blue-50);
}

/* Halaman aktif */
.page-btn.active {
    border-color: var(--blue-600);
    background: var(--blue-600);
    color: var(--white);
    cursor: default;
    pointer-events: none;
}

/* Disabled (prev/next di ujung) */
.page-btn.disabled {
    color: var(--gray-300);
    border-color: var(--gray-100);
    background: var(--gray-50);
    cursor: not-allowed;
    pointer-events: none;
}

/* Ellipsis (...) */
.page-btn.dots {
    border: none;
    background: transparent;
    color: var(--gray-400);
    letter-spacing: .08em;
    cursor: default;
    pointer-events: none;
    min-width: 24px;
}

/* Prev / Next sedikit lebih lebar */
.page-btn.prev,
.page-btn.next {
    padding: 0 13px;
    gap: 6px;
}

@media (max-width: 1024px) { .blog-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 640px)  {
    .blog-grid { grid-template-columns: 1fr; }
    .blog-search-wrap { flex-direction: column; }
    .blog-pagination { justify-content: center; }
    .page-btn { min-width: 32px; height: 32px; font-size: 12px; }
}
</style>
@endpush

@section('content')

<section class="blog-hero">
    <div class="blog-hero-ring blog-hero-ring-1"></div>
    <div class="blog-hero-ring blog-hero-ring-2"></div>
    <div class="container">
        <div class="blog-hero-badge">
            <span class="dot"></span>
            Artikel &amp; Insight Bisnis Terbaru
        </div>
        <h1>Blog &amp; <em>Artikel</em></h1>
        <p>Informasi terpercaya seputar sertifikasi ISO, perizinan usaha, K3, dan legalitas bisnis di Indonesia.</p>
        <form method="GET" action="{{ route('blogs.index') }}" class="blog-search-wrap">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel...">
            <button type="submit" class="btn btn-accent btn-lg"><i class="fas fa-search"></i> Cari</button>
        </form>
    </div>
</section>

<div class="blog-breadcrumb">
    <div class="container">
        <div class="crumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="crumb-sep"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
            <span class="crumb-current">Blog</span>
        </div>
    </div>
</div>

<section class="section section-alt">
    <div class="container">

        <div class="section-header" style="margin-bottom:32px">
            <div class="section-tag"><i class="fas fa-newspaper"></i>&nbsp; Semua Artikel</div>
            <h2 class="section-title">
                @if(request('search'))
                    Hasil Pencarian: <em>"{{ request('search') }}"</em>
                @elseif(request('category'))
                    Kategori: <em>{{ optional($categories->firstWhere('slug', request('category')))->name ?? request('category') }}</em>
                @else
                    Artikel &amp; <em>Insight</em> Terbaru
                @endif
            </h2>
        </div>

        @if($categories->isNotEmpty())
        <div class="category-filter">
            <a href="{{ route('blogs.index') }}" class="cat-btn {{ !request('category') && !request('search') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('blogs.index', ['category' => $cat->slug]) }}"
               class="cat-btn {{ request('category') === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
        @endif

        <div class="blog-grid">
            @forelse($blogs as $blog)
            <article class="blog-card">
                <a href="{{ route('blogs.show', $blog->slug) }}" class="blog-card-img-wrap">
                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="blog-card-img" loading="lazy"
                         onerror="this.src='https://via.placeholder.com/400x200/2563eb/ffffff?text=Sertifikatin'">
                </a>
                <div class="blog-card-body">
                    <div class="blog-card-meta">
                                              @if($blog->blogCategory)
                        <span class="blog-cat-badge">{{ $blog->blogCategory->name }}</span>
                        @else<span></span>@endif
                        <span class="blog-date">
                            <i class="fas fa-calendar-alt" style="font-size:11px"></i>
                            {{ $blog->created_at->format('d M Y') }}
                        </span>
                    </div>
                    <h2 class="blog-card-title">
                        <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                    </h2>
                    @if($blog->excerpt)
                    <p class="blog-card-excerpt">{{ $blog->excerpt }}</p>
                    @endif
                    <div class="blog-card-footer">
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="blog-read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                        <div class="blog-share-btns">
                            <a href="{{ $blog->whatsapp_share_url }}" target="_blank" class="blog-share-btn wa" title="Share ke WhatsApp">
                                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.77 11.77 0 0012 0C5.37 0 .04 6.54 0 13.41a11.82 11.82 0 001.64 6.1L0 24l4.61-1.5a11.92 11.92 0 007.36 2.5h.05c6.63 0 12-5.46 12-12.17a12 12 0 00-3.5-8.35z"/></svg>
                            </a>
                            <a href="{{ $blog->facebook_share_url }}" target="_blank" class="blog-share-btn fb" title="Share ke Facebook">
                                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047v-2.66c0-3.025 1.791-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.93-1.956 1.886v2.265h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
                            </a>
                            <a href="{{ $blog->twitter_share_url }}" target="_blank" class="blog-share-btn tw" title="Share ke Twitter/X">
                                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            @empty
            <div class="blog-empty">
                <div class="blog-empty-icon"><i class="fas fa-newspaper"></i></div>
                <h3>Tidak Ada Artikel Ditemukan</h3>
                <p>@if(request('search'))Tidak ada artikel yang cocok dengan pencarian <strong>"{{ request('search') }}"</strong>.@else Belum ada artikel yang dipublikasikan.@endif</p>
                <a href="{{ route('blogs.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Lihat Semua Artikel</a>
            </div>
            @endforelse
        </div>

        {{-- =============================================
             PAGINATION CUSTOM – rata kanan
             ============================================= --}}
        @if($blogs->hasPages())
        <div class="blog-pagination">
            <nav class="pagination-nav" role="navigation" aria-label="Navigasi halaman">

                {{-- Tombol Previous --}}
                @if($blogs->onFirstPage())
                    <span class="page-btn prev disabled" aria-disabled="true">
                        <i class="fas fa-chevron-left" style="font-size:11px"></i>
                        <span>Prev</span>
                    </span>
                @else
                    <a href="{{ $blogs->previousPageUrl() }}" class="page-btn prev" rel="prev" aria-label="Halaman sebelumnya">
                        <i class="fas fa-chevron-left" style="font-size:11px"></i>
                        <span>Prev</span>
                    </a>
                @endif

                {{-- Nomor Halaman --}}
                @foreach($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                    @if($page == 1 || $page == $blogs->lastPage() || abs($page - $blogs->currentPage()) <= 2)
                        @if($page == $blogs->currentPage())
                            <span class="page-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @elseif($page == 2 && $blogs->currentPage() > 4)
                        <span class="page-btn dots">…</span>
                    @elseif($page == $blogs->lastPage() - 1 && $blogs->currentPage() < $blogs->lastPage() - 3)
                        <span class="page-btn dots">…</span>
                    @endif
                @endforeach

                {{-- Tombol Next --}}
                @if($blogs->hasMorePages())
                    <a href="{{ $blogs->nextPageUrl() }}" class="page-btn next" rel="next" aria-label="Halaman berikutnya">
                        <span>Next</span>
                        <i class="fas fa-chevron-right" style="font-size:11px"></i>
                    </a>
                @else
                    <span class="page-btn next disabled" aria-disabled="true">
                        <span>Next</span>
                        <i class="fas fa-chevron-right" style="font-size:11px"></i>
                    </span>
                @endif

            </nav>
        </div>
        @endif

    </div>
</section>

<section class="section" id="kontak">
    <div class="container">
        <div class="cta-box">
            <div>
                <h2>Ada Pertanyaan Seputar Sertifikasi?</h2>
                <p>Konsultasikan kebutuhan bisnis Anda sekarang bersama tim ahli kami – gratis dan tanpa komitmen.</p>
            </div>
            <div class="cta-btns">
                <a href="https://wa.me/628113182829" class="btn btn-white btn-lg" target="_blank" rel="noopener">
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