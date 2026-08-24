{{--
    resources/views/layanan/_layout.blade.php
    Partial layout reusable untuk semua halaman layanan.
    Usage: @include('layanan._layout', ['data' => $data])
--}}

{{-- Hero Section --}}
<section class="layanan-hero">
    <div class="container">
        <div class="hero-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <span>{{ $data['kategori'] }}</span>
            <span>/</span>
            <span>{{ $data['breadcrumb'] }}</span>
        </div>
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas {{ $data['icon'] }}"></i>
            </div>
            <div>
                <p class="hero-kategori">{{ $data['kategori'] }}</p>
                <h1 class="hero-title">{{ $data['title'] }}</h1>
                <p class="hero-desc">{{ $data['deskripsi'] }}</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA Bar --}}
<div class="cta-bar">
    <div class="container cta-bar-inner">
        <p><i class="fas fa-headset"></i> Konsultasi gratis, respon cepat!</p>
        <div class="cta-bar-btns">
            <a href="https://wa.me/628113182829" class="btn-cta-wa" target="_blank" rel="noopener">
                <i class="fab fa-whatsapp"></i> Chat WhatsApp
            </a>
            <a href="tel:+628113182829" class="btn-cta-tel">
                <i class="fas fa-phone"></i> 0811-3182-829
            </a>
        </div>
    </div>
</div>

<style>
.layanan-hero {
    background: linear-gradient(135deg, #0F1E35 0%, #1E3A5F 100%);
    color: #fff;
    padding: 56px 0 48px;
}
.hero-breadcrumb {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; color: rgba(255,255,255,.55);
    margin-bottom: 28px;
}
.hero-breadcrumb a { color: rgba(255,255,255,.55); text-decoration: none; }
.hero-breadcrumb a:hover { color: #fff; }
.hero-breadcrumb span:last-child { color: rgba(255,255,255,.85); }
.hero-content { display: flex; align-items: flex-start; gap: 24px; }
.hero-icon {
    width: 64px; height: 64px; flex-shrink: 0;
    background: rgba(59,130,246,.25);
    border: 1.5px solid rgba(59,130,246,.4);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; color: #93C5FD;
}
.hero-kategori { font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #60A5FA; margin-bottom: 8px; }
.hero-title { font-size: 32px; font-weight: 800; line-height: 1.2; margin-bottom: 14px; }
.hero-desc { font-size: 15px; color: rgba(255,255,255,.75); max-width: 680px; line-height: 1.65; }

.cta-bar {
    background: #2563EB;
    padding: 14px 0;
}
.cta-bar-inner {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
}
.cta-bar p { color: #fff; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; margin: 0; }
.cta-bar-btns { display: flex; gap: 10px; }
.btn-cta-wa, .btn-cta-tel {
    display: flex; align-items: center; gap: 6px;
    padding: 8px 18px; border-radius: 6px;
    font-size: 13px; font-weight: 700;
    text-decoration: none; transition: opacity .2s;
}
.btn-cta-wa { background: #22C55E; color: #fff; }
.btn-cta-tel { background: rgba(255,255,255,.15); color: #fff; border: 1px solid rgba(255,255,255,.3); }
.btn-cta-wa:hover, .btn-cta-tel:hover { opacity: .85; }

/* ── Content Sections ── */
.layanan-body { padding: 56px 0; }
.layanan-grid { display: grid; grid-template-columns: 1fr 340px; gap: 40px; align-items: start; }
.card-section {
    background: #fff;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    padding: 28px 28px 24px;
    margin-bottom: 24px;
}
.card-section:last-child { margin-bottom: 0; }
.section-title {
    font-size: 16px; font-weight: 800;
    color: #1E3A5F; margin-bottom: 18px;
    display: flex; align-items: center; gap: 10px;
}
.section-title i { color: #2563EB; font-size: 17px; }

/* list items */
.check-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
.check-list li { display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #374151; line-height: 1.5; }
.check-list li::before {
    content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
    color: #22C55E; font-size: 12px; margin-top: 2px; flex-shrink: 0;
}

/* numbered steps */
.step-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0; }
.step-item { display: flex; gap: 14px; align-items: flex-start; position: relative; padding-bottom: 18px; }
.step-item:last-child { padding-bottom: 0; }
.step-item:not(:last-child)::after {
    content: ''; position: absolute;
    left: 14px; top: 30px; bottom: 0;
    width: 1.5px; background: #DBEAFE;
}
.step-num {
    width: 30px; height: 30px; flex-shrink: 0;
    background: #EFF6FF; border: 1.5px solid #BFDBFE;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 800; color: #2563EB;
}
.step-text { font-size: 14px; color: #374151; line-height: 1.5; padding-top: 5px; }

/* badge list */
.badge-list { display: flex; flex-wrap: wrap; gap: 8px; }
.badge-item {
    background: #EFF6FF; color: #1D4ED8;
    border: 1px solid #BFDBFE;
    border-radius: 20px; padding: 5px 14px;
    font-size: 13px; font-weight: 600;
}

/* Sidebar */
.sidebar-card {
    background: #fff; border: 1px solid #E5E7EB;
    border-radius: 12px; padding: 22px;
    margin-bottom: 20px;
}
.sidebar-card:last-child { margin-bottom: 0; }
.sidebar-title { font-size: 14px; font-weight: 800; color: #1E3A5F; margin-bottom: 14px; }
.contact-info { display: flex; flex-direction: column; gap: 10px; }
.contact-info a {
    display: flex; align-items: center; gap: 10px;
    font-size: 13.5px; color: #374151; text-decoration: none;
    padding: 10px 12px; border-radius: 8px;
    border: 1px solid #E5E7EB;
    transition: border-color .15s, background .15s;
}
.contact-info a:hover { border-color: #BFDBFE; background: #EFF6FF; }
.contact-info a i { color: #2563EB; width: 16px; text-align: center; }
.btn-wa-full {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 12px;
    background: #22C55E; color: #fff;
    border-radius: 8px; font-size: 14px; font-weight: 700;
    text-decoration: none; transition: background .15s;
    margin-top: 12px;
}
.btn-wa-full:hover { background: #16A34A; }

/* Related services */
.related-list { display: flex; flex-direction: column; gap: 6px; }
.related-list a {
    display: flex; align-items: center; gap: 8px;
    padding: 8px 10px; border-radius: 7px;
    font-size: 13px; color: #374151; text-decoration: none;
    transition: background .12s, color .12s;
}
.related-list a:hover { background: #EFF6FF; color: #1D4ED8; }
.related-list a::before {
    content: ''; width: 5px; height: 5px;
    border-radius: 50%; background: #93C5FD; flex-shrink: 0;
}

@media (max-width: 768px) {
    .layanan-grid { grid-template-columns: 1fr; }
    .hero-content { flex-direction: column; gap: 16px; }
    .hero-title { font-size: 24px; }
    .cta-bar-inner { flex-direction: column; align-items: flex-start; }
}
</style>