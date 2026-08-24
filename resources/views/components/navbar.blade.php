<style>
    /* ═══════════════════════════════════════
   TOPBAR
═══════════════════════════════════════ */
    .topbar {
        background: var(--blue-950, #0F1E35);
        color: rgba(255, 255, 255, .75);
        font-size: 12px;
        padding: 6px 0;
    }

    .topbar .inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .topbar a {
        color: rgba(255, 255, 255, .75);
        text-decoration: none;
        transition: color .2s;
    }

    .topbar a:hover {
        color: #fff;
    }

    .topbar .contact-items {
        display: flex;
        gap: 18px;
        align-items: center;
    }

    .topbar .contact-items span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .topbar .social-links {
        display: flex;
        gap: 8px;
    }

    .topbar .social-links a {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        transition: background .2s;
    }

    .topbar .social-links a:hover {
        background: #2563EB;
        color: #fff;
    }

    /* ═══════════════════════════════════════
   NAVBAR
═══════════════════════════════════════ */
    .navbar {
        background: #fff;
        box-shadow: 0 1px 8px rgba(0, 0, 0, .07);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .navbar .inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 64px;
        gap: 16px;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .nav-menu {
        display: flex;
        align-items: center;
        gap: 2px;
        list-style: none;
        margin: 0;
        padding: 0;
        flex: 1;
        justify-content: center;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 7px 12px;
        font-size: 13.5px;
        font-weight: 600;
        color: #374151;
        border-radius: 6px;
        transition: background .15s, color .15s;
        cursor: pointer;
        text-decoration: none;
    }

    .nav-link:hover,
    .nav-link.active {
        background: #EFF6FF;
        color: #1D4ED8;
    }

    .nav-link .chevron {
        font-size: 9px;
        transition: transform .2s;
    }

    .nav-item:hover .chevron {
        transform: rotate(180deg);
    }

    /* ── Mega Menu ── */
    .mega-menu {
        display: none;
        position: absolute;
        top: calc(100% + 0px);
        left: 50%;
        transform: translateX(-50%);
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, .13);
        border: 1px solid #E5E7EB;
        padding: 24px 32px 28px 32px;
        width: 1100px;
        z-index: 999;
        max-height: 85vh;
        overflow-y: auto;
    }

    .nav-item:hover .mega-menu {
        display: block;
        animation: fadeDown .16s ease;
    }

    .nav-item::after {
        content: '';
        position: absolute;
        top: 100%;
        left: -20px;
        right: -20px;
        height: 10px;
        background: transparent;
    }

    @keyframes fadeDown {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-4px);
        }

        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }

    .mega-menu-header {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        color: #2563EB;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1.5px solid #DBEAFE;
    }

    /* Grid tunggal & responsif — jumlah kolom otomatis menyesuaikan
       jumlah kategori aktif, sehingga aman bila kategori bertambah/berkurang. */
    .mega-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 24px 28px;
    }

    .mega-col-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #6B7280;
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 10px;
        padding-bottom: 7px;
        border-bottom: 1px solid #E5E7EB;
    }

    .mega-col a {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        padding: 5px 6px;
        font-size: 13px;
        color: #374151;
        border-radius: 4px;
        transition: background .1s, color .1s;
        text-decoration: none;
        line-height: 1.35;
    }

    .mega-col a::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #93C5FD;
        flex-shrink: 0;
        margin-top: 6px;
    }

    .mega-col a:hover {
        background: #EFF6FF;
        color: #1D4ED8;
    }

    /* ── CTA Buttons ── */
    .navbar-cta {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn {
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: background .15s, color .15s;
        border: none;
    }

    .btn-outline {
        border: 1.5px solid #2563EB;
        color: #2563EB;
        background: transparent;
    }

    .btn-outline:hover {
        background: #EFF6FF;
    }

    .btn-wa {
        background: #22C55E;
        color: #fff;
    }

    .btn-wa:hover {
        background: #16A34A;
    }

    /* ── Hamburger ── */
    .hamburger {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        padding: 6px;
        border-radius: 6px;
        transition: background .15s;
    }

    .hamburger:hover {
        background: #F3F4F6;
    }

    .hamburger .bar {
        display: block;
        width: 22px;
        height: 2px;
        background: #374151;
        border-radius: 2px;
        transition: all .25s ease;
        transform-origin: center;
    }

    .hamburger .bar+.bar {
        margin-top: 5px;
    }

    .hamburger.open .bar:nth-child(1) {
        transform: translateY(7px) rotate(45deg);
    }

    .hamburger.open .bar:nth-child(2) {
        opacity: 0;
        transform: scaleX(0);
    }

    .hamburger.open .bar:nth-child(3) {
        transform: translateY(-7px) rotate(-45deg);
    }

    /* ═══════════════════════════════════════
   MOBILE DRAWER
═══════════════════════════════════════ */
    .mobile-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 30, 53, 0.5);
        z-index: 1100;
        backdrop-filter: blur(2px);
        opacity: 0;
        transition: opacity .25s;
    }

    .mobile-overlay.active {
        display: block;
        opacity: 1;
    }

    .mobile-drawer {
        position: fixed;
        top: 0;
        right: 0;
        width: 320px;
        max-width: 90vw;
        height: 100dvh;
        background: #fff;
        z-index: 1200;
        display: flex;
        flex-direction: column;
        transform: translateX(100%);
        transition: transform .3s cubic-bezier(.4, 0, .2, 1);
        overflow: hidden;
    }

    .mobile-drawer.open {
        transform: translateX(0);
    }

    .drawer-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #E5E7EB;
        background: #0F1E35;
        flex-shrink: 0;
    }

    .drawer-brand {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .drawer-close {
        background: rgba(255, 255, 255, .1);
        border: none;
        cursor: pointer;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        transition: background .15s;
    }

    .drawer-close:hover {
        background: rgba(255, 255, 255, .2);
    }

    .drawer-cta {
        display: flex;
        gap: 8px;
        padding: 12px 20px;
        border-bottom: 1px solid #E5E7EB;
        background: #F8FAFC;
        flex-shrink: 0;
    }

    .drawer-cta .btn {
        flex: 1;
        justify-content: center;
        font-size: 12.5px;
        padding: 8px 10px;
    }

    .drawer-cta .btn-outline {
        border-width: 1.5px;
    }

    .drawer-nav {
        flex: 1;
        overflow-y: auto;
        padding: 8px 0 24px;
        -webkit-overflow-scrolling: touch;
    }

    .drawer-nav-link {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 600;
        color: #1F2937;
        text-decoration: none;
        transition: background .1s, color .1s;
        border-left: 3px solid transparent;
    }

    .drawer-nav-link:hover,
    .drawer-nav-link.active {
        background: #EFF6FF;
        color: #1D4ED8;
        border-left-color: #2563EB;
    }

    .drawer-nav-link i.icon {
        width: 18px;
        color: #6B7280;
        font-size: 13px;
    }

    .drawer-accordion-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 600;
        color: #1F2937;
        background: none;
        border: none;
        border-left: 3px solid transparent;
        cursor: pointer;
        transition: background .1s, color .1s;
        text-align: left;
    }

    .drawer-accordion-btn:hover {
        background: #EFF6FF;
        color: #1D4ED8;
        border-left-color: #2563EB;
    }

    .drawer-accordion-btn.open {
        background: #EFF6FF;
        color: #1D4ED8;
        border-left-color: #2563EB;
    }

    .drawer-accordion-btn .acc-arrow {
        font-size: 10px;
        transition: transform .25s;
        flex-shrink: 0;
    }

    .drawer-accordion-btn.open .acc-arrow {
        transform: rotate(180deg);
    }

    .drawer-accordion-body {
        display: none;
        background: #F8FAFC;
        border-bottom: 1px solid #E5E7EB;
    }

    .drawer-accordion-body.open {
        display: block;
    }

    .acc-section {
        padding: 12px 20px 4px 20px;
    }

    .acc-section-title {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #2563EB;
        margin-bottom: 4px;
        padding-bottom: 6px;
        border-bottom: 1px solid #DBEAFE;
    }

    .acc-section a {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        padding: 7px 8px;
        font-size: 13px;
        color: #374151;
        border-radius: 4px;
        text-decoration: none;
        transition: background .1s, color .1s;
        line-height: 1.35;
    }

    .acc-section a::before {
        content: '';
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #93C5FD;
        flex-shrink: 0;
        margin-top: 7px;
    }

    .acc-section a:hover {
        background: #EFF6FF;
        color: #1D4ED8;
    }

    .drawer-contact {
        flex-shrink: 0;
        background: #0F1E35;
        padding: 14px 20px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .drawer-contact a {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: rgba(255, 255, 255, .75);
        text-decoration: none;
        transition: color .2s;
    }

    .drawer-contact a:hover {
        color: #fff;
    }

    .drawer-contact a i {
        width: 14px;
        color: #60A5FA;
        font-size: 12px;
    }

    /* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
    @media (max-width: 1024px) {
        .mega-menu {
            width: 95vw;
        }
    }

    @media (max-width: 768px) {

        .nav-menu,
        .navbar-cta {
            display: none;
        }

        .hamburger {
            display: flex;
            flex-direction: column;
        }

        .topbar .contact-items span:not(:first-child) {
            display: none;
        }
    }

    @media (max-width: 400px) {
        .mobile-drawer {
            width: 100vw;
            max-width: 100vw;
        }

        html {
            scroll-behavior: smooth;
        }
    }
</style>

@php
    // Kategori beserta layanan aktifnya, dibagikan lewat View Composer
    // (App\Providers\AppServiceProvider). Fallback ke koleksi kosong
    // agar navbar tidak error kalau composer belum terpasang.
    $navCategories = $navCategories ?? collect();
@endphp

{{-- ═══════════ TOP BAR ═══════════ --}}
<div class="topbar">
    <div class="container">
        <div class="inner">
            <div class="contact-items">
                <span>
                    <i class="fa fa-phone"></i>
                    <a href="tel:+628113182829">0811-3182-829</a>
                </span>
                <span>
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:info@sertifikatin.com">info@sertifikatin.com</a>
                </span>
                <span>
                    <i class="fa fa-clock"></i>
                    Senin &ndash; Sabtu, 08.00 &ndash; 17.00 WIB
                </span>
            </div>
            <div class="social-links">
                <a href=" https://www.instagram.com/sertifikatinaja" target="_blank" rel="noopener"
                    class="footer-social" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://www.facebook.com/sertifikatinaja" target="_blank" rel="noopener" class="footer-social"
                    aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.tiktok.com/@sertifikatinaja" target="_blank" rel="noopener" class="footer-social"
                    aria-label="TikTok">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="https://wa.me/628113182829" target="_blank" rel="noopener" aria-label="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ MAIN NAVBAR ═══════════ --}}
<nav class="navbar" role="navigation" aria-label="Navigasi utama">
    <div class="container">
        <div class="inner">

            <a href="{{ route('home') }}" class="navbar-brand">
                <img src="{{ asset('images/logo-sertifikatin.png') }}" alt="Sertifikatin Indonesia"
                    style="height: 44px; width: auto; object-fit: contain;">
            </a>

            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>

                {{-- ── Mega Menu: Semua Layanan (dinamis dari kategori & layanan aktif) ── --}}
                <li class="nav-item">
                    <span class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" role="button"
                        tabindex="0">
                        Layanan <i class="fas fa-chevron-down chevron"></i>
                    </span>

                    <div class="mega-menu" role="menu">
                        <div class="mega-menu-header">
                            <i class="fas fa-th-large"></i>&nbsp; Semua Layanan Kami
                        </div>

                        <div class="mega-grid">
                            @foreach($navCategories as $category)
                                <div class="mega-col">
                                    <div class="mega-col-title">{{ $category->name }}</div>
                                    @foreach($category->services as $service)
                                        <a href="{{ route('layanan.show', $service->slug) }}">{{ $service->name }}</a>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="{{ route('blogs.index') }}"
                        class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">
                        Blog
                    </a>
                </li>
            </ul>

            <div class="navbar-cta">
                <a href="https://wa.me/628113182829" class="btn btn-wa" target="_blank" rel="noopener">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>

                @auth
                    <div class="auth-dropdown" style="position:relative;">
                        <button class="btn btn-user" id="userMenuBtn" onclick="toggleUserMenu()"
                            style="background:#eff6ff;color:#1d4ed8;border:1.5px solid #bfdbfe;gap:.4rem;">
                            <i class="fas fa-user-circle"></i>
                            <span
                                style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ Str::words(Auth::user()->name, 1, '') }}</span>
                            <i class="fas fa-chevron-down" style="font-size:9px" id="userMenuChevron"></i>
                        </button>
                        <div id="userMenu"
                            style="display:none;position:absolute;right:0;top:calc(100% + 8px);background:#fff;border:1px solid #e5e7eb;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.1);min-width:180px;z-index:999;overflow:hidden;">
                            <div style="padding:.75rem 1rem;border-bottom:1px solid #f1f5f9;">
                                <div style="font-size:.8rem;font-weight:700;color:#1e293b;">{{ Auth::user()->name }}</div>
                                <div style="font-size:.72rem;color:#94a3b8;">{{ Auth::user()->email }}</div>
                            </div>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                    style="display:flex;align-items:center;gap:.6rem;padding:.65rem 1rem;font-size:.82rem;color:#374151;text-decoration:none;transition:background .15s;"
                                    onmouseover="this.style.background='#f8fafc'"
                                    onmouseout="this.style.background='transparent'">
                                    <i class="fas fa-th-large" style="color:#2563eb;width:14px"></i> Admin Dashboard
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    style="width:100%;display:flex;align-items:center;gap:.6rem;padding:.65rem 1rem;font-size:.82rem;color:#ef4444;background:none;border:none;cursor:pointer;font-family:inherit;"
                                    onmouseover="this.style.background='#fef2f2'"
                                    onmouseout="this.style.background='transparent'">
                                    <i class="fas fa-sign-out-alt" style="width:14px"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn" style="background:#2563eb;color:#fff;">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                @endauth
            </div>

            <button class="hamburger" id="hamburgerBtn" onclick="toggleDrawer()" aria-label="Buka menu"
                aria-expanded="false" aria-controls="mobileDrawer">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>

        </div>
    </div>
</nav>

{{-- ═══════════ MOBILE OVERLAY + DRAWER ═══════════ --}}
<div class="mobile-overlay" id="mobileOverlay" onclick="closeDrawer()" aria-hidden="true"></div>

<div class="mobile-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="Menu navigasi">

    <div class="drawer-header">
        <a href="{{ route('home') }}" class="drawer-brand" onclick="closeDrawer()">
            <img src="{{ asset('images/logo-sertifikatin.png') }}" alt="Sertifikatin Indonesia"
                style="height: 36px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
        </a>
        <button class="drawer-close" onclick="closeDrawer()" aria-label="Tutup menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="drawer-cta">
        <a href="https://wa.me/628113182829" class="btn btn-wa" target="_blank" rel="noopener" onclick="closeDrawer()">
            <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
    </div>

    @auth
        <div
            style="padding:.75rem 1.25rem;border-bottom:1px solid #e5e7eb;background:#f8fafc;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:.82rem;font-weight:700;color:#1e293b;">{{ Auth::user()->name }}</div>
                <div style="font-size:.72rem;color:#94a3b8;">{{ Auth::user()->email }}</div>
            </div>
            <div style="display:flex;gap:.5rem;align-items:center;">
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" onclick="closeDrawer()"
                        style="font-size:.75rem;padding:.4rem .7rem;background:#eff6ff;color:#2563eb;border-radius:6px;text-decoration:none;font-weight:600;">
                        <i class="fas fa-th-large"></i> Admin
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        style="font-size:.75rem;padding:.4rem .7rem;background:#fef2f2;color:#ef4444;border:none;border-radius:6px;cursor:pointer;font-family:inherit;font-weight:600;">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    @else
        <div style="padding:.6rem 1.25rem;border-bottom:1px solid #e5e7eb;display:flex;gap:.5rem;">
            <a href="{{ route('login') }}" onclick="closeDrawer()"
                style="flex:1;display:flex;align-items:center;justify-content:center;gap:.4rem;padding:.6rem;border-radius:6px;background:#2563eb;color:#fff;text-decoration:none;font-size:.82rem;font-weight:700;">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="{{ route('register') }}" onclick="closeDrawer()"
                style="flex:1;display:flex;align-items:center;justify-content:center;gap:.4rem;padding:.6rem;border-radius:6px;border:1.5px solid #2563eb;color:#2563eb;text-decoration:none;font-size:.82rem;font-weight:700;">
                <i class="fas fa-user-plus"></i> Daftar
            </a>
        </div>
    @endauth

    <nav class="drawer-nav" aria-label="Navigasi mobile">

        <a href="{{ route('home') }}" class="drawer-nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
            onclick="closeDrawer()">
            <i class="fas fa-home icon"></i> Beranda
        </a>

        {{-- Accordion: Layanan (dinamis dari kategori & layanan aktif) --}}
        <button class="drawer-accordion-btn {{ request()->routeIs('layanan.*') ? 'open' : '' }}" id="accLayananBtn"
            onclick="toggleAccordion('accLayanan', this)"
            aria-expanded="{{ request()->routeIs('layanan.*') ? 'true' : 'false' }}" aria-controls="accLayanan">
            <span style="display:flex;align-items:center;gap:8px;">
                <i class="fas fa-th-large" style="width:18px;color:#6B7280;font-size:13px;"></i>
                Layanan
            </span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>

        <div class="drawer-accordion-body {{ request()->routeIs('layanan.*') ? 'open' : '' }}" id="accLayanan">
            @foreach($navCategories as $category)
                <div class="acc-section">
                    <div class="acc-section-title">{{ $category->name }}</div>
                    @foreach($category->services as $service)
                        <a href="{{ route('layanan.show', $service->slug) }}"
                            onclick="closeDrawer()">{{ $service->name }}</a>
                    @endforeach
                </div>
            @endforeach
        </div>{{-- /accordion body --}}

        <a href="{{ route('blogs.index') }}" class="drawer-nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}"
            onclick="closeDrawer()">
            <i class="fas fa-newspaper icon"></i> Blog
        </a>

    </nav>

    <div class="drawer-contact">
        <a href="tel:+628113182829">
            <i class="fas fa-phone"></i>
            0811-3182-829
        </a>
        <a href="mailto:info@sertifikatin.com">
            <i class="fas fa-envelope"></i>
            info@sertifikatin.com
        </a>
    </div>

</div>

<script>
    function toggleDrawer() {
        const drawer = document.getElementById('mobileDrawer');
        const overlay = document.getElementById('mobileOverlay');
        const btn = document.getElementById('hamburgerBtn');
        const isOpen = drawer.classList.contains('open');

        if (isOpen) {
            closeDrawer();
        } else {
            drawer.classList.add('open');
            overlay.classList.add('active');
            btn.classList.add('open');
            btn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeDrawer() {
        const drawer = document.getElementById('mobileDrawer');
        const overlay = document.getElementById('mobileOverlay');
        const btn = document.getElementById('hamburgerBtn');

        drawer.classList.remove('open');
        overlay.classList.remove('active');
        btn.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    function toggleAccordion(bodyId, btn) {
        const body = document.getElementById(bodyId);
        const isOpen = body.classList.contains('open');

        body.classList.toggle('open', !isOpen);
        btn.classList.toggle('open', !isOpen);
        btn.setAttribute('aria-expanded', String(!isOpen));
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeDrawer(); closeUserMenu(); }
    });

    function toggleUserMenu() {
        const menu = document.getElementById('userMenu');
        const chevron = document.getElementById('userMenuChevron');
        if (!menu) return;
        const isOpen = menu.style.display === 'block';
        menu.style.display = isOpen ? 'none' : 'block';
        if (chevron) chevron.style.transform = isOpen ? '' : 'rotate(180deg)';
    }
    function closeUserMenu() {
        const menu = document.getElementById('userMenu');
        const chevron = document.getElementById('userMenuChevron');
        if (menu) menu.style.display = 'none';
        if (chevron) chevron.style.transform = '';
    }
    document.addEventListener('click', function (e) {
        const btn = document.getElementById('userMenuBtn');
        const menu = document.getElementById('userMenu');
        if (menu && btn && !btn.contains(e.target) && !menu.contains(e.target)) closeUserMenu();
    });
</script>