@extends('layouts.app')

@section('title', 'Login – Sertifikatin.com')
@section('meta_description', 'Masuk ke akun Sertifikatin.com untuk memantau sertifikasi, perizinan, dan legalitas bisnis Anda.')

@push('styles')
<style>
/* ══════════════════════════════════════════════════
   LOGIN PAGE — same token names as the homepage
   (blue-950…50, accent, gray scale, radius + shadow).
   If layouts.app already defines :root with these,
   this block is redundant and safe to delete.
══════════════════════════════════════════════════ */
:root {
    --blue-950: #0b1c36;
    --blue-900: #12294f;
    --blue-800: #1a3a6b;
    --blue-700: #1d4ed8;
    --blue-600: #2563eb;
    --blue-500: #3b82f6;
    --blue-400: #60a5fa;
    --blue-300: #93c5fd;
    --blue-200: #bfdbfe;
    --blue-100: #dbeafe;
    --blue-50: #eff6ff;
    --accent: #fbbf24;
    --white: #ffffff;
    --gray-900: #111827;
    --gray-800: #1f2937;
    --gray-700: #374151;
    --gray-600: #4b5563;
    --gray-500: #6b7280;
    --gray-400: #9ca3af;
    --gray-300: #d1d5db;
    --gray-200: #e5e7eb;
    --gray-100: #f3f4f6;
    --gray-50: #f9fafb;
    --radius-xl: 20px;
    --radius-lg: 16px;
    --radius-md: 12px;
    --radius-sm: 8px;
    --shadow-lg: 0 10px 30px rgba(15,23,42,.12);
    --shadow-md: 0 6px 18px rgba(15,23,42,.08);
    --shadow-blue: 0 10px 24px rgba(37,99,235,.18);
}

/* ══════════════════════════════════════════════════
   LAYOUT — two-panel, fills space under the real
   navbar (measured by JS at the bottom since we don't
   control the navbar's markup/height from here)
══════════════════════════════════════════════════ */
body.login-no-scroll {
    overflow: hidden;
}

.auth-page {
    display: flex;
    overflow: hidden;
}

/* ── Left Panel (same treatment as the homepage hero) ── */
.panel-left {
    width: 44%;
    background: linear-gradient(135deg, var(--blue-950) 0%, var(--blue-800) 55%, var(--blue-600) 100%);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: clamp(1rem, 3vh, 2rem);
    padding: clamp(1.25rem, 3vh, 2.25rem) clamp(1.5rem, 3vw, 2.75rem);
    overflow: hidden;
    flex-shrink: 0;
}

.panel-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
}

.hero-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.07);
    pointer-events: none;
}

.hero-ring-1 { width: 320px; height: 320px; top: -100px; right: -90px; }
.hero-ring-2 { width: 460px; height: 460px; top: -180px; right: -170px; }

.panel-top { position: relative; z-index: 1; }

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 999px;
    padding: 5px 14px;
    font-size: 11.5px;
    color: rgba(255,255,255,.9);
    margin-top: clamp(.6rem, 2vh, 1.4rem);
    margin-bottom: clamp(.6rem, 1.6vh, 1rem);
}

.hero-badge .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #4ade80;
    flex-shrink: 0;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: .6; transform: scale(1.3); }
}

.panel-copy h2 {
    font-size: clamp(1.3rem, 2.6vw, 1.85rem);
    font-weight: 800;
    line-height: 1.2;
    color: var(--white);
    margin-bottom: .6rem;
    max-width: 380px;
}

.panel-copy h2 em { font-style: normal; color: var(--accent); }

.panel-copy p {
    font-size: .83rem;
    color: rgba(255,255,255,.75);
    line-height: 1.6;
    max-width: 320px;
}

/* ── Status card (same visual language as .hero-card / .service-chip) ── */
.hero-card {
    position: relative;
    z-index: 1;
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-lg);
    padding: clamp(.85rem, 2vh, 1.25rem) clamp(1rem, 2vw, 1.4rem);
    max-width: 320px;
}

.hero-card-title {
    font-weight: 700;
    font-size: .85rem;
    color: var(--white);
    margin-bottom: .7rem;
}

.status-row {
    display: flex;
    align-items: center;
    gap: .6rem;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: var(--radius-sm);
    padding: .45rem .7rem;
    margin-bottom: .4rem;
}

.status-row:last-child { margin-bottom: 0; }

.status-icon {
    width: 26px;
    height: 26px;
    border-radius: 6px;
    background: rgba(255,255,255,.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: var(--white);
    flex-shrink: 0;
}

.status-text { font-size: 12px; font-weight: 600; color: rgba(255,255,255,.92); }

.status-tag {
    margin-left: auto;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .04em;
    padding: 2px 8px;
    border-radius: 999px;
}

.status-tag.done { background: rgba(74,222,128,.18); color: #4ade80; }
.status-tag.progress { background: rgba(251,191,36,.18); color: var(--accent); }

/* ── Stats row (same pattern as the homepage stats bar) ── */
.panel-stats {
    position: relative;
    z-index: 1;
    display: flex;
    border-top: 1px solid rgba(255,255,255,.12);
    padding-top: clamp(.7rem, 2vh, 1.2rem);
}

.stat-item { flex: 1; text-align: center; }
.stat-item + .stat-item { border-left: 1px solid rgba(255,255,255,.12); }
.stat-number { font-size: clamp(1rem, 1.6vw, 1.2rem); font-weight: 800; color: var(--white); line-height: 1; margin-bottom: 3px; }
.stat-number span { color: var(--accent); }
.stat-label { font-size: .64rem; color: rgba(255,255,255,.6); font-weight: 500; }

/* ══════════════════════════════════════════════════
   RIGHT PANEL — form
══════════════════════════════════════════════════ */
.panel-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: clamp(1rem, 3vh, 2rem);
    background: var(--white);
    min-height: 0;
    overflow: hidden;
    /* aman untuk iPhone dengan notch/home-indicator */
    padding-left: max(clamp(1rem, 3vh, 2rem), env(safe-area-inset-left));
    padding-right: max(clamp(1rem, 3vh, 2rem), env(safe-area-inset-right));
    padding-bottom: max(clamp(1rem, 3vh, 2rem), env(safe-area-inset-bottom));
}

.form-wrap { width: 100%; max-width: 380px; }

.form-title { font-size: clamp(1.25rem, 2.2vw, 1.55rem); font-weight: 800; color: var(--gray-900); margin-bottom: .3rem; }
.form-title span { color: var(--blue-600); }
.form-sub { font-size: .82rem; color: var(--gray-600); margin-bottom: clamp(1rem, 2.5vh, 1.5rem); }
.form-sub a { color: var(--blue-600); font-weight: 700; text-decoration: none; }
.form-sub a:hover { text-decoration: underline; }

/* Alerts */
.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: var(--radius-sm);
    padding: .65rem .9rem;
    display: flex;
    gap: .6rem;
    font-size: .8rem;
    color: #b91c1c;
    margin-bottom: 1rem;
}

.alert-success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: var(--radius-sm);
    padding: .65rem .9rem;
    font-size: .8rem;
    color: #15803d;
    margin-bottom: 1rem;
}

/* Form fields — icon chip echoes .card-icon / .chip-icon from the homepage */
.form-group { margin-bottom: clamp(.7rem, 1.8vh, 1rem); }

.auth-page label {
    display: block;
    font-size: .7rem;
    font-weight: 700;
    color: var(--gray-500);
    margin-bottom: .4rem;
    letter-spacing: .05em;
    text-transform: uppercase;
}

.input-wrap {
    position: relative;
    display: flex;
    align-items: center;
    gap: .6rem;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius-md);
    padding: 0 .55rem;
    background: var(--gray-50);
    transition: border-color .2s, background .2s, box-shadow .2s;
}

.input-wrap:focus-within { border-color: var(--blue-400); background: var(--white); box-shadow: 0 0 0 4px var(--blue-50); }
.input-wrap.has-error { border-color: #fca5a5; background: #fff; }

.input-icon-chip {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    background: var(--blue-100);
    color: var(--blue-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    flex-shrink: 0;
}

.auth-page input[type=email],
.auth-page input[type=password],
.auth-page input[type=text] {
    flex: 1;
    width: 100%;
    padding: .62rem 0;
    border: none;
    background: transparent;
    font-size: .85rem;
    font-family: inherit;
    outline: none;
    color: var(--gray-900);
}

.field-error { font-size: .72rem; color: #ef4444; margin-top: .3rem; }

/* Show/hide password toggle */
.toggle-password {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--gray-400);
    font-size: .85rem;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color .2s;
    /* target sentuh nyaman meski ikon kecil */
    width: 40px;
    height: 40px;
}

.toggle-password:hover { color: var(--gray-600); }

.row-inline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: .5rem;
    margin-bottom: clamp(.8rem, 2vh, 1.2rem);
}

.check-label { display: flex; align-items: center; gap: .45rem; font-size: .8rem; color: var(--gray-700); cursor: pointer; }
.check-label input { width: 16px; height: 16px; accent-color: var(--blue-600); cursor: pointer; }

/* Submit — same weight/lift as .btn-primary on the homepage */
.btn-submit {
    width: 100%;
    padding: .78rem;
    background: var(--blue-600);
    color: var(--white);
    font-size: .9rem;
    font-weight: 700;
    border: none;
    border-radius: var(--radius-md);
    cursor: pointer;
    font-family: inherit;
    letter-spacing: .01em;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    transition: background .2s, transform .15s, box-shadow .2s;
    box-shadow: var(--shadow-blue);
    min-height: 44px;
}

.btn-submit:hover { background: var(--blue-700); transform: translateY(-1px); box-shadow: 0 12px 28px rgba(37,99,235,.26); }
.btn-submit:active { transform: translateY(0); }

.auth-page input:focus-visible,
.btn-submit:focus-visible,
.btn-wa-alt:focus-visible,
.auth-page a:focus-visible,
.check-label input:focus-visible {
    outline: 2px solid var(--blue-500);
    outline-offset: 2px;
}

.divider {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin: clamp(.7rem, 1.8vh, 1.1rem) 0;
    color: var(--gray-400);
    font-size: .74rem;
}

.divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--gray-200); }

/* WhatsApp alt — matches the homepage's WhatsApp green (wa-icon / cs-callcenter) */
.btn-wa-alt {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    width: 100%;
    padding: .68rem;
    border-radius: var(--radius-md);
    border: 1.5px solid var(--gray-200);
    background: var(--white);
    font-size: .84rem;
    font-weight: 600;
    color: var(--gray-700);
    text-decoration: none;
    transition: border-color .2s, background .2s;
    min-height: 44px;
}

.btn-wa-alt:hover { border-color: #22c55e; background: #f0fdf4; color: #15803d; }
.btn-wa-alt i { color: #22c55e; font-size: 1.05rem; }

.trust-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .9rem;
    margin-top: clamp(.8rem, 2vh, 1.3rem);
    flex-wrap: wrap;
}

.trust-item { display: flex; align-items: center; gap: .3rem; font-size: .68rem; color: var(--gray-500); }
.trust-item i { color: var(--blue-600); font-size: .76rem; }

.alt-link { text-align: center; margin-top: clamp(.8rem, 2vh, 1.3rem); font-size: .82rem; color: var(--gray-600); }
.alt-link a { color: var(--blue-600); font-weight: 700; text-decoration: none; }
.alt-link a:hover { text-decoration: underline; }

/* ══════════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════════ */

/* Layar pendek (landscape HP, browser bar terbuka): buang baris
   paling tidak penting dulu, jangan sampai scroll */
@media (max-height: 620px) {
    .trust-row { display: none; }
}

/* Tablet ke bawah: sembunyikan panel kiri, form jadi satu kolom penuh */
@media (max-width: 768px) {
    .panel-left { display: none; }

    .panel-right {
        padding: clamp(1rem, 4vh, 2rem) 1.25rem;
        padding-left: max(1.25rem, env(safe-area-inset-left));
        padding-right: max(1.25rem, env(safe-area-inset-right));
        padding-bottom: max(1.25rem, env(safe-area-inset-bottom));
    }

    /* form saja kadang masih lebih tinggi dari viewport saat keyboard
       terbuka — izinkan scroll khusus untuk kondisi satu-kolom ini */
    body.login-no-scroll { overflow: auto; }

    /* Footer bawaan layouts.app disembunyikan khusus di halaman ini —
       body.login-no-scroll hanya ditambahkan oleh script di bawah saat
       halaman login aktif, jadi tidak memengaruhi halaman lain.
       Sesuaikan selector ini kalau footer Anda bukan salah satu dari ini. */
    body.login-no-scroll footer,
    body.login-no-scroll .site-footer,
    body.login-no-scroll #footer {
        display: none !important;
    }

    /* WAJIB 16px: di bawah itu Safari iOS otomatis zoom saat fokus input */
    .auth-page input[type=email],
    .auth-page input[type=password],
    .auth-page input[type=text] {
        font-size: 16px;
        padding: .72rem 0;
    }

    .form-title { text-align: center; }
    .form-sub { text-align: center; }
}

/* HP kecil (iPhone SE, dsb.) */
@media (max-width: 400px) {
    .panel-right { padding: 1.1rem .9rem; }
    .form-wrap { max-width: 100%; }
    .form-title { font-size: 1.3rem; }
    .form-sub { font-size: .78rem; }

    .row-inline { gap: .4rem; }
    .check-label { font-size: .76rem; }

    .trust-row { gap: .6rem; }
    .trust-item { font-size: .62rem; }
    .trust-item i { font-size: .7rem; }

    .btn-submit { font-size: .85rem; padding: .74rem; }
    .btn-wa-alt { font-size: .8rem; }
}
</style>
@endpush

@section('content')

{{-- ══ AUTH BODY — fits the space under the real navbar, no page scroll ══ --}}
<div class="auth-page" id="authPage">

    {{-- ── LEFT PANEL (disembunyikan otomatis di ≤768px lewat CSS) ── --}}
    <div class="panel-left">
        <div class="hero-ring hero-ring-1"></div>
        <div class="hero-ring hero-ring-2"></div>

        <div class="panel-top">
            <div class="hero-badge">
                <span class="dot"></span>
                Login Aman &amp; Terenkripsi &middot; SSL
            </div>

            <div class="panel-copy">
                <h2>Kelola <em>sertifikasi &amp; legalitas</em><br>bisnis Anda</h2>
                <p>Masuk untuk memantau progres sertifikasi, perizinan, dan pendirian badan usaha Anda dari satu dashboard.</p>
            </div>
        </div>

        <div class="panel-stats">
            <div class="stat-item">
                <div class="stat-number">2.500<span>+</span></div>
                <div class="stat-label">Klien aktif</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">44<span>+</span></div>
                <div class="stat-label">Jenis layanan</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">4.9<span>★</span></div>
                <div class="stat-label">Rating klien</div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT PANEL — form (satu-satunya panel yang tampil di mobile) ── --}}
    <div class="panel-right">
        <div class="form-wrap">

            <h1 class="form-title">Masuk ke <span>Sertifikatin</span></h1>
            <p class="form-sub">
                Belum punya akun? <a href="{{ route('register') }}">Daftar gratis sekarang →</a>
            </p>

            @if(session('success'))
                <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if($errors->has('email'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle" style="margin-top:2px;flex-shrink:0"></i>
                    <div>{{ $errors->first('email') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <div class="input-wrap {{ $errors->has('email') ? 'has-error' : '' }}">
                        <div class="input-icon-chip"><i class="fas fa-envelope"></i></div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@perusahaan.com" autocomplete="email" autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap {{ $errors->has('password') ? 'has-error' : '' }}">
                        <div class="input-icon-chip"><i class="fas fa-lock"></i></div>
                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            autocomplete="current-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('password', this)"
                            aria-label="Tampilkan/sembunyikan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="row-inline">
                    <label class="check-label">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    Masuk ke Akun &nbsp;→
                </button>
            </form>

            <div class="divider">atau hubungi kami lewat</div>

            <a href="https://wa.me/628113182829?text=Halo, saya ingin konsultasi layanan sertifikasi." class="btn-wa-alt" target="_blank" rel="noopener">
                <i class="fab fa-whatsapp"></i> Konsultasi via WhatsApp
            </a>

            <div class="trust-row">
                <span class="trust-item"><i class="fas fa-lock"></i> SSL Enkripsi</span>
                <span class="trust-item"><i class="fas fa-check-circle"></i> Gratis Selamanya</span>
                <span class="trust-item"><i class="fas fa-server"></i> Server Indonesia</span>
            </div>

            <p class="alt-link">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>

        </div>
    </div>

</div>

<script>
    // Fits .auth-page to whatever height is left below the real navbar,
    // and locks page scroll while this view is active — without touching
    // layouts.app itself. Measures live, so it works no matter how tall
    // your navbar actually renders. Re-measures on resize AND orientation
    // change (mobile rotate) and on visualViewport changes (keyboard open).
    (function () {
        var el = document.getElementById('authPage');
        if (!el) return;

        function fit() {
            var top = el.getBoundingClientRect().top;
            var vh = window.visualViewport ? window.visualViewport.height : window.innerHeight;
            el.style.height = Math.max(360, vh - top) + 'px';
        }

        document.body.classList.add('login-no-scroll');
        fit();

        window.addEventListener('resize', fit);
        window.addEventListener('orientationchange', fit);
        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', fit);
        }
    })();

    // Show/hide password toggle
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

@endsection