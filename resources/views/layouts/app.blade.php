<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dynamic title & meta --}}
    <title>@yield('title', 'Sertifikatin.com – Solusi Sertifikasi & Legalitas Bisnis Indonesia')</title>
    <meta name="description" content="@yield('meta_description', 'Sertifikatin.com – Jasa sertifikasi ISO, SMK3, halal, SKK konstruksi, pendirian perusahaan, dan perizinan usaha terpercaya di Indonesia.')">
    <meta name="keywords"    content="@yield('meta_keywords', 'sertifikasi ISO, SMK3, halal, SKK konstruksi, pendirian PT, perizinan usaha, Indonesia')">

    {{-- Open Graph --}}
    <meta property="og:title"       content="@yield('og_title', 'Sertifikatin.com')">
    <meta property="og:description" content="@yield('og_description', 'Solusi sertifikasi dan legalitas bisnis terpercaya di Indonesia.')">
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="{{ url()->current() }}">

    {{-- Fonts & Icons --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-50:  #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-300: #93c5fd;
            --blue-400: #60a5fa;
            --blue-500: #3b82f6;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-800: #1e40af;
            --blue-900: #1e3a8a;
            --blue-950: #172554;
            --accent:   #f59e0b;
            --gray-50:  #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --white:    #ffffff;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.05);
            --shadow-md: 0 4px 16px rgba(0,0,0,.10);
            --shadow-lg: 0 12px 40px rgba(0,0,0,.13);
            --shadow-blue: 0 8px 30px rgba(37,99,235,.25);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--gray-800);
            background: var(--white);
            line-height: 1.65;
            font-size: 15px;
            overflow-x: hidden;
        }

        h1,h2,h3,h4,h5 { font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.25; }
        a  { text-decoration: none; color: inherit; }
        img { max-width: 100%; }
        ul  { list-style: none; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        /* ── Shared Button System ── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 20px;
            border-radius: var(--radius-md);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            border: none;
            transition: all .18s;
        }
        .btn-outline { background: transparent; border: 1.5px solid var(--blue-600); color: var(--blue-600); }
        .btn-outline:hover { background: var(--blue-50); }
        .btn-primary { background: var(--blue-600); color: var(--white); box-shadow: var(--shadow-blue); }
        .btn-primary:hover { background: var(--blue-700); transform: translateY(-1px); box-shadow: 0 10px 35px rgba(37,99,235,.3); }
        .btn-white   { background: var(--white); color: var(--blue-700); }
        .btn-white:hover { background: var(--blue-50); }
        .btn-ghost   { background: rgba(255,255,255,.15); color: var(--white); border: 1.5px solid rgba(255,255,255,.35); }
        .btn-ghost:hover { background: rgba(255,255,255,.25); }
        .btn-lg { padding: 13px 28px; font-size: 15px; }

        /* ── Section Commons ── */
        .section     { padding: 80px 0; }
        .section-alt  { background: var(--gray-50); }
        .section-blue { background: var(--blue-950); color: var(--white); }

        .section-header { text-align: center; margin-bottom: 52px; }
        .section-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--blue-100); color: var(--blue-700);
            font-size: 12px; font-weight: 700;
            letter-spacing: .06em; text-transform: uppercase;
            padding: 5px 14px; border-radius: 999px; margin-bottom: 14px;
        }
        .section-title { font-size: clamp(24px,3.2vw,36px); font-weight: 800; color: var(--gray-900); margin-bottom: 14px; }
        .section-title em { font-style: normal; color: var(--blue-600); }
        .section-subtitle { font-size: 16px; color: var(--gray-600); max-width: 560px; margin: 0 auto; line-height: 1.7; }
        .section-blue .section-title    { color: var(--white); }
        .section-blue .section-subtitle { color: rgba(255,255,255,.7); }
        .section-blue .section-tag      { background: rgba(255,255,255,.12); color: rgba(255,255,255,.85); }

        /* ── Floating WhatsApp ── */
        .wa-float {
            position: fixed; bottom: 28px; right: 28px;
            width: 56px; height: 56px;
            background: #25D366;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; color: var(--white);
            box-shadow: 0 6px 24px rgba(37,211,102,.4);
            z-index: 999;
            transition: transform .2s;
        }
        .wa-float:hover { transform: scale(1.1); }
    </style>

    {{-- Page-specific styles --}}
    @stack('styles')
</head>
<body>

    {{-- Navbar component --}}
    @include('components.navbar')

    {{-- Main content area --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer component --}}
    @include('components.footer')

    {{-- Floating WhatsApp --}}
    <a href="https://wa.me/628113182829?text=Halo, saya ingin konsultasi layanan sertifikasi."
   class="wa-float" target="_blank" rel="noopener" title="Chat WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

    {{-- Global JS --}}
    <script>
        /* Navbar scroll shadow */
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.navbar');
            if (!nav) return;
            nav.style.boxShadow = window.scrollY > 10
                ? '0 4px 20px rgba(0,0,0,.12)'
                : '0 2px 12px rgba(0,0,0,.07)';
        });

        /* Mobile hamburger toggle */
        function toggleMenu() {
            const menu = document.querySelector('.nav-menu');
            const cta  = document.querySelector('.navbar-cta');
            const isOpen = menu.dataset.open === '1';
            if (isOpen) {
                menu.removeAttribute('style');
                menu.dataset.open = '0';
            } else {
                Object.assign(menu.style, {
                    display:'flex', flexDirection:'column',
                    position:'absolute', top:'68px', left:'0', right:'0',
                    background:'#fff', padding:'16px',
                    boxShadow:'0 8px 24px rgba(0,0,0,.12)', zIndex:'999'
                });
                menu.dataset.open = '1';
            }
        }

        /* Scroll fade-in */
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.style.opacity  = '1';
                    e.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll(
            '.layanan-card, .kenapa-card, .testi-card, .iso-badge, .proses-step'
        ).forEach(el => {
            el.style.opacity   = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity .45s ease, transform .45s ease';
            observer.observe(el);
        });
    </script>

    {{-- Page-specific scripts --}}
    @stack('scripts')
</body>
</html>