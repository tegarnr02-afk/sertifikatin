@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    /* ══════════════════════════════════════════════════
       Token warna sama seperti halaman home / login / register.
       Kalau admin.layouts.app sudah punya :root ini, blok ini
       redundant dan aman dihapus.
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

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 1.25rem;
      margin-bottom: 2.25rem;
    }

    .stat-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      padding: 1.5rem 1.4rem;
      border: 1.5px solid var(--gray-200);
      box-shadow: 0 1px 3px rgba(15,23,42,.04);
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      position: relative;
      overflow: hidden;
      min-width: 0;
      transition: transform .22s, box-shadow .22s, border-color .22s;
    }

    .stat-card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0;
      height: 3px; background: var(--blue-600);
      transform: scaleX(0); transition: transform .22s; transform-origin: left;
    }

    .stat-card:hover {
      transform: translateY(-4px);
      border-color: var(--blue-300);
      box-shadow: var(--shadow-blue);
    }

    .stat-card:hover::before {
      transform: scaleX(1);
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: var(--radius-md);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
      flex-shrink: 0;
      margin-bottom: 1rem;
      transition: transform .2s;
    }

    .stat-card:hover .stat-icon {
      transform: scale(1.06);
    }

    .stat-icon.blue {
      background: var(--blue-100);
      color: var(--blue-700);
    }

    .stat-icon.green {
      background: #f0fdf4;
      color: #16a34a;
    }

    .stat-icon.orange {
      background: #fffbeb;
      color: var(--accent);
    }

    .stat-icon.purple {
      background: #faf5ff;
      color: #7c3aed;
    }

    .stat-icon.gray {
      background: var(--gray-100);
      color: var(--gray-500);
    }

    .stat-label {
      font-size: .72rem;
      font-weight: 600;
      color: var(--gray-500);
      text-transform: uppercase;
      letter-spacing: .04em;
      margin-bottom: .35rem;
    }

    .stat-value {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 1.85rem;
      font-weight: 800;
      color: var(--gray-900);
      line-height: 1;
    }

    .section-title {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--gray-900);
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: .5rem;
    }

    .section-title i {
      color: var(--blue-600);
    }

    .data-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.25rem;
    }

    .table-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1.5px solid var(--gray-200);
      box-shadow: var(--shadow-md);
      overflow: hidden;
      transition: border-color .2s, box-shadow .2s;
    }

    .table-card:hover {
      border-color: var(--blue-200);
      box-shadow: var(--shadow-lg);
    }

    .table-card-header {
      padding: 1.1rem 1.25rem;
      border-bottom: 1px solid var(--gray-200);
      background: var(--gray-50);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: .5rem;
    }

    .table-card-title {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-weight: 700;
      font-size: .92rem;
      color: var(--gray-900);
      display: flex;
      align-items: center;
      gap: .6rem;
    }

    .table-card-title .title-icon {
      width: 30px;
      height: 30px;
      border-radius: var(--radius-sm);
      background: var(--blue-100);
      color: var(--blue-700);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .8rem;
      flex-shrink: 0;
    }

    .btn-view-all {
      font-size: .78rem;
      color: var(--blue-600);
      text-decoration: none;
      font-weight: 700;
      white-space: nowrap;
    }

    .btn-view-all:hover {
      text-decoration: underline;
    }

    .mini-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .mini-table td {
      padding: .8rem 1.25rem;
      font-size: .82rem;
      border-bottom: 1px solid var(--gray-100);
      vertical-align: middle;
    }

    .mini-table td:first-child {
      overflow: hidden;
    }

    .mini-table tr:last-child td {
      border-bottom: none;
    }

    .mini-table tr {
      transition: background .15s;
    }

    .mini-table tr:hover td {
      background: var(--blue-50);
    }

    .mini-table .item-name {
      color: var(--gray-900);
      font-weight: 600;
      margin-bottom: .15rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .mini-table .item-meta {
      color: var(--gray-400);
      font-size: .76rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      padding: .3rem .7rem;
      border-radius: 999px;
      font-size: .72rem;
      font-weight: 700;
      letter-spacing: .02em;
      white-space: nowrap;
    }

    .badge::before {
      content: '';
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: currentColor;
      flex-shrink: 0;
    }

    .badge-green {
      background: #dcfce7;
      color: #166534;
    }

    .badge-gray {
      background: var(--gray-100);
      color: var(--gray-600);
    }

    .badge-orange {
      background: #fef3c7;
      color: #92400e;
    }

    .empty-state {
      padding: 2.5rem 1.5rem;
      text-align: center;
      color: var(--gray-400);
      font-size: .85rem;
    }

    .empty-state i {
      font-size: 1.6rem;
      color: var(--gray-300);
      display: block;
      margin-bottom: .6rem;
    }

    .quick-actions {
      display: flex;
      gap: .75rem;
      flex-wrap: wrap;
      margin-bottom: 1.75rem;
    }

    .btn-action {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      padding: .65rem 1.25rem;
      border-radius: var(--radius-sm);
      font-size: .875rem;
      font-weight: 700;
      text-decoration: none;
      font-family: inherit;
      white-space: nowrap;
      transition: background .2s, transform .15s, box-shadow .2s, border-color .2s;
    }

    .btn-action:active {
      transform: translateY(0);
    }

    .btn-primary {
      background: var(--blue-600);
      color: var(--white);
      box-shadow: var(--shadow-blue);
    }

    .btn-primary:hover {
      background: var(--blue-700);
      transform: translateY(-1px);
      box-shadow: 0 12px 28px rgba(37, 99, 235, .26);
    }

    .btn-secondary {
      background: var(--white);
      color: var(--gray-700);
      border: 1.5px solid var(--gray-200);
    }

    .btn-secondary:hover {
      border-color: var(--blue-400);
      background: var(--blue-50);
      color: var(--blue-700);
    }

    /* ══════════════════════════════════════════════════
       MOBILE
       Breakpoint 768px selaras dengan titik sidebar admin
       berubah jadi overlay (lihat admin.layouts.app).
    ══════════════════════════════════════════════════ */
    @media (max-width: 768px) {
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: .85rem;
        margin-bottom: 1.75rem;
      }

      .stat-card {
        padding: 1.1rem 1rem;
        align-items: center;
        text-align: center;
      }

      .stat-icon {
        width: 42px;
        height: 42px;
        font-size: 1rem;
        margin-bottom: .7rem;
      }

      .stat-label {
        font-size: .66rem;
        line-height: 1.25;
      }

      .stat-value {
        font-size: 1.4rem;
      }

      .section-title {
        font-size: .92rem;
      }

      .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: .6rem;
        margin-bottom: 1.5rem;
      }

      .btn-action {
        justify-content: center;
        width: 100%;
        padding: .65rem .6rem;
        font-size: .78rem;
        text-align: center;
      }

      .data-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .table-card-header {
        padding: .9rem 1rem;
      }

      .table-card-title {
        font-size: .85rem;
      }

      .mini-table td {
        padding: .65rem 1rem;
        font-size: .8rem;
      }
    }

    /* Layar sangat sempit: kartu stat & tombol aksi tetap 3 dan 2 kolom
       (2 baris/3 baris rapi), cuma diperkecil lagi biar tidak mepet */
    @media (max-width: 380px) {
      .stats-grid {
        gap: .6rem;
      }

      .stat-card {
        padding: .9rem .7rem;
      }

      .stat-icon {
        width: 34px;
        height: 34px;
        font-size: .85rem;
        margin-bottom: .55rem;
      }

      .stat-label {
        font-size: .6rem;
      }

      .stat-value {
        font-size: 1.2rem;
      }

      .btn-action {
        font-size: .72rem;
        padding: .6rem .4rem;
      }
    }
  </style>
@endpush

@section('content')
  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon blue"><i class="fas fa-concierge-bell"></i></div>
      <div>
        <div class="stat-label">Total Layanan</div>
        <div class="stat-value">{{ $stats['total_services'] }}</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
      <div>
        <div class="stat-label">Layanan Aktif</div>
        <div class="stat-value">{{ $stats['active_services'] }}</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon purple"><i class="fas fa-newspaper"></i></div>
      <div>
        <div class="stat-label">Total Blog</div>
        <div class="stat-value">{{ $stats['total_blogs'] }}</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon orange"><i class="fas fa-globe"></i></div>
      <div>
        <div class="stat-label">Blog Published</div>
        <div class="stat-value">{{ $stats['published_blogs'] }}</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon gray"><i class="fas fa-file-alt"></i></div>
      <div>
        <div class="stat-label">Blog Draft</div>
        <div class="stat-value">{{ $stats['draft_blogs'] }}</div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="section-title"><i class="fas fa-bolt"></i> Aksi Cepat</div>
  <div class="quick-actions">
    <a href="{{ route('admin.services.create') }}" class="btn-action btn-primary">
      <i class="fas fa-plus"></i> Tambah Layanan
    </a>
    <a href="{{ route('admin.blogs.create') }}" class="btn-action btn-primary">
      <i class="fas fa-plus"></i> Tulis Artikel
    </a>
    <a href="{{ route('admin.services.index') }}" class="btn-action btn-secondary">
      <i class="fas fa-concierge-bell"></i> Kelola Layanan
    </a>
    <a href="{{ route('admin.categories.index') }}" class="btn-action btn-secondary">
      <i class="fas fa-folder-open"></i> Kategori Layanan
    </a>
    <a href="{{ route('admin.blogs.index') }}" class="btn-action btn-secondary">
      <i class="fas fa-newspaper"></i> Kelola Blog
    </a>
    <a href="{{ route('admin.blog-categories.index') }}" class="btn-action btn-secondary">
      <i class="fas fa-tags"></i> Kategori Blog
    </a>
  </div>

  <!-- Recent Data -->
  <div class="data-grid">
    <!-- Recent Services -->
    <div class="table-card">
      <div class="table-card-header">
        <span class="table-card-title">
          <span class="title-icon"><i class="fas fa-concierge-bell"></i></span>
          Layanan Terbaru
        </span>
        <a href="{{ route('admin.services.index') }}" class="btn-view-all">Lihat semua →</a>
      </div>
      @if($recentServices->count())
        <table class="mini-table">
          @foreach($recentServices as $service)
            <tr>
              <td>
                <div class="item-name">{{ $service->name }}</div>
                <div class="item-meta">{{ $service->category->name ?? '-' }}</div>
              </td>
              <td style="text-align:right; width:110px;">
                @if($service->status === 'active')
                  <span class="badge badge-green">Aktif</span>
                @else
                  <span class="badge badge-gray">Nonaktif</span>
                @endif
              </td>
            </tr>
          @endforeach
        </table>
      @else
        <div class="empty-state"><i class="fas fa-inbox"></i><br>Belum ada layanan</div>
      @endif
    </div>

    <!-- Recent Blogs -->
    <div class="table-card">
      <div class="table-card-header">
        <span class="table-card-title">
          <span class="title-icon"><i class="fas fa-newspaper"></i></span>
          Artikel Terbaru
        </span>
        <a href="{{ route('admin.blogs.index') }}" class="btn-view-all">Lihat semua →</a>
      </div>
      @if($recentBlogs->count())
        <table class="mini-table">
          @foreach($recentBlogs as $blog)
            <tr>
              <td>
                <div class="item-name">{{ Str::limit($blog->title, 35) }}</div>
                <div class="item-meta">{{ $blog->category ?? 'Uncategorized' }}</div>
              </td>
              <td style="text-align:right; width:110px;">
                @if($blog->is_published)
                  <span class="badge badge-green">Published</span>
                @else
                  <span class="badge badge-orange">Draft</span>
                @endif
              </td>
            </tr>
          @endforeach
        </table>
      @else
        <div class="empty-state"><i class="fas fa-inbox"></i><br>Belum ada artikel</div>
      @endif
    </div>
  </div>
@endsection