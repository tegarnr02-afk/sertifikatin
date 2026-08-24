<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin') — Sertifikatin.com</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    /* ══════════════════════════════════════════════════
       Token warna & style sama seperti halaman home /
       login / register / dashboard. Definisi tunggal di
       sini — halaman lain tidak perlu redefine :root lagi.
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

      /* Alias layout (biar sisa kode di bawah tetap ringkas) */
      --primary: var(--blue-600);
      --primary-dark: var(--blue-700);
      --sidebar-bg: var(--blue-950);
      --sidebar-hover: rgba(255,255,255,.08);
      --sidebar-active: var(--blue-600);
      --sidebar-width: 260px;
      --topbar-h: 64px;
      --text-main: var(--gray-900);
      --text-muted: var(--gray-500);
      --border: var(--gray-200);
      --bg: var(--gray-50);
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg);
      color: var(--text-main);
    }

    /* ── Sidebar ── */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: var(--sidebar-width);
      background: linear-gradient(180deg, var(--blue-950) 0%, var(--blue-900) 100%);
      display: flex;
      flex-direction: column;
      z-index: 100;
      transition: transform .3s;
    }

    .sidebar-brand {
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
      display: flex;
      align-items: center;
      gap: .75rem;
    }

    .sidebar-brand .brand-icon {
      width: 38px;
      height: 38px;
      background: var(--blue-600);
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .9rem;
      color: #fff;
      flex-shrink: 0;
      box-shadow: var(--shadow-blue);
    }

    .sidebar-brand .brand-text {
      color: #fff;
    }

    .sidebar-brand .brand-name {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: .95rem;
      line-height: 1.2;
    }

    .sidebar-brand .brand-sub {
      font-size: .72rem;
      color: rgba(255,255,255,.5);
    }

    .sidebar-nav {
      flex: 1;
      padding: 1rem 0;
      overflow-y: auto;
    }

    .nav-label {
      font-size: .68rem;
      font-weight: 700;
      color: rgba(255,255,255,.35);
      text-transform: uppercase;
      letter-spacing: .08em;
      padding: .75rem 1.5rem .35rem;
    }

    .nav-item {
      display: block;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .65rem 1.5rem;
      color: rgba(255,255,255,.6);
      text-decoration: none;
      font-size: .875rem;
      font-weight: 500;
      transition: background .15s, color .15s;
      border-radius: 0;
      position: relative;
    }

    .nav-link:hover {
      background: var(--sidebar-hover);
      color: #fff;
    }

    .nav-link.active {
      background: var(--sidebar-active);
      color: #fff;
      font-weight: 600;
      box-shadow: var(--shadow-blue);
    }

    .nav-link i {
      width: 18px;
      text-align: center;
      flex-shrink: 0;
    }

    .sidebar-footer {
      padding: 1rem 1.5rem;
      border-top: 1px solid rgba(255, 255, 255, .08);
    }

    .sidebar-user {
      display: flex;
      align-items: center;
      gap: .75rem;
      margin-bottom: .75rem;
    }

    .user-avatar {
      width: 36px;
      height: 36px;
      background: var(--blue-600);
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 700;
      font-size: .85rem;
      flex-shrink: 0;
    }

    .user-info .user-name {
      color: #fff;
      font-size: .85rem;
      font-weight: 600;
    }

    .user-info .user-role {
      color: rgba(255,255,255,.4);
      font-size: .72rem;
    }

    .btn-logout {
      display: flex;
      align-items: center;
      gap: .5rem;
      width: 100%;
      padding: .6rem 1rem;
      background: rgba(239, 68, 68, .1);
      border: 1px solid rgba(239, 68, 68, .2);
      color: #f87171;
      border-radius: var(--radius-sm);
      font-size: .8rem;
      font-family: inherit;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s, color .2s;
      text-decoration: none;
      justify-content: center;
    }

    .btn-logout:hover {
      background: #ef4444;
      color: #fff;
    }

    /* ── Main area ── */
    .main {
      margin-left: var(--sidebar-width);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .topbar {
      height: var(--topbar-h);
      background: var(--white);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      padding: 0 1.5rem;
      gap: 1rem;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .topbar-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: 1rem;
      color: var(--gray-900);
      flex: 1;
    }

    .topbar-actions {
      display: flex;
      gap: .5rem;
      align-items: center;
    }

    .btn-website {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      padding: .45rem .9rem;
      border-radius: var(--radius-sm);
      background: var(--blue-50);
      color: var(--blue-700);
      font-size: .8rem;
      font-weight: 600;
      text-decoration: none;
      transition: background .2s, color .2s;
    }

    .btn-website:hover {
      background: var(--blue-100);
    }

    .content {
      flex: 1;
      padding: 1.75rem;
    }

    /* ── Alerts ── */
    .alert {
      padding: .85rem 1.1rem;
      border-radius: var(--radius-sm);
      margin-bottom: 1.25rem;
      display: flex;
      align-items: center;
      gap: .6rem;
      font-size: .875rem;
    }

    .alert-success {
      background: #f0fdf4;
      border: 1px solid #a7f3d0;
      color: #065f46;
    }

    .alert-error {
      background: #fef2f2;
      border: 1px solid #fca5a5;
      color: #b91c1c;
    }

    /* ── Mobile toggle ── */
    .menu-toggle {
      display: none;
      background: none;
      border: none;
      cursor: pointer;
      color: var(--text-main);
      font-size: 1.2rem;
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .5);
      z-index: 99;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.open {
        transform: translateX(0);
      }

      .sidebar-overlay.show {
        display: block;
      }

      .main {
        margin-left: 0;
      }

      .menu-toggle {
        display: block;
      }
    }
  </style>
  @stack('styles')
</head>

<body>

  <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon"><i class="fas fa-shield-alt"></i></div>
      <div class="brand-text">
        <div class="brand-name">Sertifikatin.com</div>
        <div class="brand-sub">Admin Panel</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">Menu Utama</div>
      <a href="{{ route('admin.dashboard') }}"
        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
      </a>

      <div class="nav-label">Konten</div>
      <a href="{{ route('admin.services.index') }}"
        class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
        <i class="fas fa-concierge-bell"></i> Kelola Layanan
      </a>
      <a href="{{ route('admin.categories.index') }}"
        class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="fas fa-folder-open"></i> Kategori Layanan
      </a>
      <a href="{{ route('admin.blogs.index') }}"
        class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
        <i class="fas fa-newspaper"></i> Kelola Blog
      </a>
      <a href="{{ route('admin.blog-categories.index') }}"
        class="nav-link {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}">
        <i class="fas fa-tags"></i> Kategori Blog
      </a>

      <div class="nav-label">Lainnya</div>
      <a href="{{ route('home') }}" target="_blank" class="nav-link">
        <i class="fas fa-globe"></i> Lihat Website
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
        <div class="user-info">
          <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
          <div class="user-role">Administrator</div>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    </div>
  </aside>

  <main class="main">
    <div class="topbar">
      <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
      <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
      <div class="topbar-actions">
        <a href="{{ route('home') }}" target="_blank" class="btn-website">
          <i class="fas fa-external-link-alt"></i> Website
        </a>
      </div>
    </div>

    <div class="content">
      @if(session('success'))
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">
          <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
      @endif

      @yield('content')
    </div>
  </main>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
      document.getElementById('sidebarOverlay').classList.toggle('show');
    }
  </script>
  @stack('scripts')
</body>

</html>