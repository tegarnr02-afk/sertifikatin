@extends('layouts.app')

@section('title', 'Daftar Akun – Sertifikatin.com')
@section('meta_description', 'Buat akun gratis di Sertifikatin.com untuk mengurus sertifikasi ISO, perizinan, dan legalitas bisnis Anda.')

@push('styles')
<style>
/* ══════════════════════════════════════════════════
   REGISTER PAGE — same token names as the homepage
   and the login page (blue-950…50, accent, gray scale,
   radius + shadow). If layouts.app already defines
   :root with these, this block is redundant and safe
   to delete.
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
   LAYOUT
══════════════════════════════════════════════════ */
body.register-no-scroll {
    overflow: hidden;
}

.auth-page {
    display: flex;
    overflow: hidden;
}

/* ── Left Panel (same treatment as the homepage hero / login page) ── */
.panel-left {
    width: 44%;
    background: linear-gradient(135deg, var(--blue-950) 0%, var(--blue-800) 55%, var(--blue-600) 100%);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: clamp(.75rem, 2.2vh, 1.4rem);
    padding: clamp(1.1rem, 2.6vh, 2rem) clamp(1.5rem, 3vw, 2.75rem);
    overflow: hidden;
    flex-shrink: 0;
}

.panel-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
}

.hero-ring { position: absolute; border-radius: 50%; border: 1px solid rgba(255,255,255,.07); pointer-events: none; }
.hero-ring-1 { width: 320px; height: 320px; top: -100px; right: -90px; }
.hero-ring-2 { width: 460px; height: 460px; top: -180px; right: -170px; }

.panel-top { position: relative; z-index: 1; }

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(74,222,128,.15);
    border: 1px solid rgba(74,222,128,.35);
    border-radius: 999px;
    padding: 5px 14px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: .04em;
    color: #4ade80;
    margin-bottom: clamp(.5rem, 1.4vh, .9rem);
}

.panel-copy h2 {
    font-size: clamp(1.2rem, 2.4vw, 1.7rem);
    font-weight: 800;
    line-height: 1.2;
    color: var(--white);
    margin-bottom: .5rem;
    max-width: 380px;
}

.panel-copy h2 em { font-style: normal; color: var(--accent); }

.panel-copy p {
    font-size: .8rem;
    color: rgba(255,255,255,.75);
    line-height: 1.55;
    max-width: 320px;
}

/* ── Benefits (same chip/icon language as the homepage) ── */
.benefit-list {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: clamp(.4rem, 1.1vh, .65rem);
    margin-top: clamp(.6rem, 1.6vh, 1.1rem);
}

.benefit-item { display: flex; align-items: flex-start; gap: .65rem; }

.benefit-icon {
    width: 26px;
    height: 26px;
    flex-shrink: 0;
    border-radius: 7px;
    background: rgba(255,255,255,.15);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 11px;
}

.benefit-text { font-size: .78rem; color: rgba(255,255,255,.75); line-height: 1.4; }
.benefit-text strong { color: var(--white); display: block; font-size: .82rem; margin-bottom: 1px; }

/* Drop the descriptions on short viewports so titles alone still fit
   without scrolling — same instinct as hiding .trust-row below. */
@media (max-height: 760px) {
    .benefit-text span.desc { display: none; }
}

/* ── Stats row (same pattern as the homepage stats bar / login page) ── */
.panel-stats {
    position: relative;
    z-index: 1;
    display: flex;
    border-top: 1px solid rgba(255,255,255,.12);
    padding-top: clamp(.6rem, 1.6vh, 1.1rem);
}

.stat-item { flex: 1; text-align: center; }
.stat-item + .stat-item { border-left: 1px solid rgba(255,255,255,.12); }
.stat-number { font-size: clamp(.95rem, 1.5vw, 1.15rem); font-weight: 800; color: var(--white); line-height: 1; margin-bottom: 3px; }
.stat-number span { color: var(--accent); }
.stat-label { font-size: .62rem; color: rgba(255,255,255,.6); font-weight: 500; }

/* ══════════════════════════════════════════════════
   RIGHT PANEL — form
══════════════════════════════════════════════════ */
.panel-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: clamp(.85rem, 2.4vh, 1.75rem);
    background: var(--white);
    min-height: 0;
    overflow: hidden;
    /* aman untuk iPhone dengan notch/home-indicator */
    padding-left: max(clamp(.85rem, 2.4vh, 1.75rem), env(safe-area-inset-left));
    padding-right: max(clamp(.85rem, 2.4vh, 1.75rem), env(safe-area-inset-right));
    padding-bottom: max(clamp(.85rem, 2.4vh, 1.75rem), env(safe-area-inset-bottom));
}

.form-wrap { width: 100%; max-width: 380px; }

.form-title { font-size: clamp(1.2rem, 2.1vw, 1.5rem); font-weight: 800; color: var(--gray-900); margin-bottom: .28rem; }
.form-title span { color: var(--blue-600); }
.form-sub { font-size: .8rem; color: var(--gray-600); margin-bottom: clamp(.75rem, 1.8vh, 1.2rem); }
.form-sub a { color: var(--blue-600); font-weight: 700; text-decoration: none; }
.form-sub a:hover { text-decoration: underline; }

.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: var(--radius-sm);
    padding: .6rem .85rem;
    display: flex;
    gap: .6rem;
    font-size: .78rem;
    color: #b91c1c;
    margin-bottom: .85rem;
}

/* Form fields — icon chip echoes .card-icon / .chip-icon from the homepage */
.form-group { margin-bottom: clamp(.5rem, 1.3vh, .8rem); }

.auth-page label {
    display: block;
    font-size: .68rem;
    font-weight: 700;
    color: var(--gray-500);
    margin-bottom: .35rem;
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
    width: 26px;
    height: 26px;
    border-radius: 7px;
    background: var(--blue-100);
    color: var(--blue-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    flex-shrink: 0;
}

.auth-page input[type=email],
.auth-page input[type=password],
.auth-page input[type=text] {
    flex: 1;
    width: 100%;
    padding: .55rem 0;
    border: none;
    background: transparent;
    font-size: .84rem;
    font-family: inherit;
    outline: none;
    color: var(--gray-900);
}

.field-error { font-size: .7rem; color: #ef4444; margin-top: .25rem; }
.form-hint { font-size: .68rem; color: var(--gray-400); margin-top: .25rem; }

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
    width: 38px;
    height: 38px;
}

.toggle-password:hover { color: var(--gray-600); }

/* Submit — same weight/lift as .btn-primary on the homepage / login page */
.btn-submit {
    width: 100%;
    padding: .72rem;
    margin-top: .25rem;
    background: var(--blue-600);
    color: var(--white);
    font-size: .88rem;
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
.auth-page a:focus-visible {
    outline: 2px solid var(--blue-500);
    outline-offset: 2px;
}

.trust-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .85rem;
    margin-top: clamp(.6rem, 1.6vh, 1.1rem);
    flex-wrap: wrap;
}

.trust-item { display: flex; align-items: center; gap: .3rem; font-size: .66rem; color: var(--gray-500); }
.trust-item i { color: var(--blue-600); font-size: .74rem; }

.alt-link { text-align: center; margin-top: clamp(.6rem, 1.6vh, 1.1rem); font-size: .8rem; color: var(--gray-600); }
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
    body.register-no-scroll { overflow: auto; }

    /* Footer bawaan layouts.app disembunyikan khusus di halaman ini —
       body.register-no-scroll hanya ditambahkan oleh script di bawah saat
       halaman register aktif, jadi tidak memengaruhi halaman lain.
       Sesuaikan selector ini kalau footer Anda bukan salah satu dari ini. */
    body.register-no-scroll footer,
    body.register-no-scroll .site-footer,
    body.register-no-scroll #footer {
        display: none !important;
    }

    /* WAJIB 16px: di bawah itu Safari iOS otomatis zoom saat fokus input */
    .auth-page input[type=email],
    .auth-page input[type=password],
    .auth-page input[type=text] {
        font-size: 16px;
        padding: .68rem 0;
    }

    .form-title { text-align: center; }
    .form-sub { text-align: center; }
}

/* HP kecil (iPhone SE, dsb.) */
@media (max-width: 400px) {
    .panel-right { padding: 1.1rem .9rem; }
    .form-wrap { max-width: 100%; }
    .form-title { font-size: 1.25rem; }
    .form-sub { font-size: .76rem; }

    .trust-row { gap: .55rem; }
    .trust-item { font-size: .6rem; }
    .trust-item i { font-size: .68rem; }

    .btn-submit { font-size: .84rem; padding: .7rem; }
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
            <div class="hero-badge">MULAI PERJALANAN BISNIS ANDA</div>

            <div class="panel-copy">
                <h2>Daftar sekali, urus semua <em>dari sini</em></h2>
                <p>Bergabung dengan ribuan pemilik bisnis yang sudah mempercayakan legalitas dan sertifikasi ke Sertifikatin.com.</p>
            </div>

            <div class="benefit-list">
                <div class="benefit-item">
                    <div class="benefit-icon"><i class="fas fa-certificate"></i></div>
                    <div class="benefit-text">
                        <strong>44+ Jenis Layanan</strong>
                        <span class="desc">ISO, SMK3, Halal, SKK, Pendirian PT, dan banyak lagi</span>
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon"><i class="fas fa-headset"></i></div>
                    <div class="benefit-text">
                        <strong>Konsultasi Gratis</strong>
                        <span class="desc">Tim ahli kami siap membantu proses dari awal hingga selesai</span>
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="benefit-text">
                        <strong>Proses Transparan</strong>
                        <span class="desc">Pantau status sertifikasi Anda secara real-time</span>
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon"><i class="fas fa-bolt"></i></div>
                    <div class="benefit-text">
                        <strong>Cepat &amp; Terpercaya</strong>
                        <span class="desc">Pengalaman sejak 2018 dengan 2.500+ klien puas</span>
                    </div>
                </div>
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

            <h1 class="form-title">Buat Akun <span>Gratis</span></h1>
            <p class="form-sub">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini →</a>
            </p>

            @if($errors->any())
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle" style="margin-top:2px;flex-shrink:0"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-wrap {{ $errors->has('name') ? 'has-error' : '' }}">
                        <div class="input-icon-chip"><i class="fas fa-user"></i></div>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="Nama lengkap Anda" autocomplete="name" autofocus>
                    </div>
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <div class="input-wrap {{ $errors->has('email') ? 'has-error' : '' }}">
                        <div class="input-icon-chip"><i class="fas fa-envelope"></i></div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@perusahaan.com" autocomplete="email">
                    </div>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap {{ $errors->has('password') ? 'has-error' : '' }}">
                        <div class="input-icon-chip"><i class="fas fa-lock"></i></div>
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                            autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('password', this)"
                            aria-label="Tampilkan/sembunyikan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="form-hint">Gunakan kombinasi huruf dan angka</p>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <div class="input-icon-chip"><i class="fas fa-lock"></i></div>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password Anda" autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', this)"
                            aria-label="Tampilkan/sembunyikan konfirmasi password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Buat Akun Gratis &nbsp;→
                </button>
            </form>

            <div class="trust-row">
                <span class="trust-item"><i class="fas fa-lock"></i> SSL Enkripsi</span>
                <span class="trust-item"><i class="fas fa-check-circle"></i> Gratis Selamanya</span>
                <span class="trust-item"><i class="fas fa-server"></i> Server Indonesia</span>
            </div>

            <p class="alt-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>

        </div>
    </div>

</div>

<script>
    // Fits .auth-page to whatever height is left below the real navbar,
    // and locks page scroll while this view is active — mirrors the
    // same script on the login page. Re-measures on resize, orientation
    // change (mobile rotate), and visualViewport changes (keyboard open).
    (function () {
        var el = document.getElementById('authPage');
        if (!el) return;

        function fit() {
            var top = el.getBoundingClientRect().top;
            var vh = window.visualViewport ? window.visualViewport.height : window.innerHeight;
            el.style.height = Math.max(360, vh - top) + 'px';
        }

        document.body.classList.add('register-no-scroll');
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