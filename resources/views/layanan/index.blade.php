@extends('layouts.app')

@section('title', 'Layanan – Sertifikatin.com')
@section('meta_description', 'Semua layanan sertifikasi, perizinan, dan pendirian perusahaan dari Sertifikatin.com.')

@push('styles')
  <style>
    .layanan-index-hero {
      background: linear-gradient(135deg, #0F1E35 0%, #1E3A5F 100%);
      color: #fff;
      padding: 56px 0 48px;
    }

    .layanan-index-hero h1 {
      font-size: clamp(26px, 4vw, 40px);
      font-weight: 800;
      margin-bottom: 12px;
    }

    .layanan-index-hero p {
      color: rgba(255, 255, 255, .72);
      max-width: 560px;
    }

    .layanan-filter {
      background: #fff;
      border-bottom: 1px solid #e5e7eb;
      padding: 16px 0;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .filter-inner {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      align-items: center;
    }

    .filter-inner input,
    .filter-inner select {
      padding: .55rem .9rem;
      border: 1.5px solid #e5e7eb;
      border-radius: 8px;
      font-size: .875rem;
      outline: none;
      font-family: inherit;
    }

    .filter-inner input:focus,
    .filter-inner select:focus {
      border-color: #2563eb;
    }

    .filter-inner button {
      padding: .55rem 1rem;
      border-radius: 8px;
      border: none;
      background: #2563eb;
      color: #fff;
      font-size: .875rem;
      cursor: pointer;
      font-family: inherit;
    }

    .layanan-section {
      padding: 56px 0;
    }

    .layanan-section .section-header {
      margin-bottom: 32px;
    }

    .layanan-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 24px;
    }

    .service-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 24px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      transition: transform .2s, box-shadow .2s;
      box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
    }

    .service-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(37, 99, 235, .12);
    }

    .sc-icon {
      width: 48px;
      height: 48px;
      background: #eff6ff;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      color: #2563eb;
    }

    .sc-cat {
      font-size: .72rem;
      font-weight: 700;
      color: #60a5fa;
      text-transform: uppercase;
      letter-spacing: .06em;
    }

    .sc-name {
      font-size: 1rem;
      font-weight: 700;
      color: #1e3a5f;
    }

    .sc-desc {
      font-size: .875rem;
      color: #64748b;
      line-height: 1.55;
      flex: 1;
    }

    .sc-link {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      font-size: .85rem;
      font-weight: 600;
      color: #2563eb;
      text-decoration: none;
      margin-top: auto;
    }

    .sc-link:hover {
      gap: .6rem;
    }

    .empty-state {
      padding: 4rem;
      text-align: center;
      color: #94a3b8;
    }

    /* Category group heading */
    .cat-heading {
      font-size: 1.1rem;
      font-weight: 800;
      color: #1e3a5f;
      margin-bottom: 16px;
      padding-bottom: 8px;
      border-bottom: 2px solid #eff6ff;
      margin-top: 40px;
    }

    .cat-heading:first-child {
      margin-top: 0;
    }
  </style>
@endpush

@section('content')
  {{-- Hero --}}
  <section class="layanan-index-hero">
    <div class="container">
      <p
        style="font-size:.8rem; font-weight:700; color:#60a5fa; text-transform:uppercase; letter-spacing:.08em; margin-bottom:8px">
        Semua Layanan</p>
      <h1>Layanan Sertifikasi &amp; Legalitas Bisnis</h1>
      <p>Kami hadir untuk membantu perusahaan Anda mendapatkan sertifikasi, perizinan, dan pendirian usaha secara resmi
        dan legal.</p>
    </div>
  </section>

  {{-- Filter --}}
  <div class="layanan-filter">
    <div class="container">
      <form method="GET" class="filter-inner">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari layanan...">
        <select name="category">
          <option value="">Semua Kategori</option>
          @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
          @endforeach
        </select>
        <button type="submit"><i class="fas fa-search"></i> Cari</button>
        @if(request()->hasAny(['search', 'category']))
          <a href="{{ route('layanan.index') }}"
            style="color:#64748b; font-size:.875rem; padding:.5rem; text-decoration:none">✕ Reset</a>
        @endif
      </form>
    </div>
  </div>

  {{-- Services --}}
  <div class="layanan-section">
    <div class="container">
      @if($services->count())
       @php $grouped = $services->groupBy('category.name'); @endphp
        @foreach($grouped as $category => $items)
          <div class="cat-heading"><i class="fas fa-folder-open" style="color:#2563eb; margin-right:.4rem"></i>
            {{ $category }}</div>
          <div class="layanan-grid" style="margin-bottom:16px">
            @foreach($items as $service)
              <a href="{{ route('layanan.show', $service->slug) }}" class="service-card" style="text-decoration:none">
                <div class="sc-icon"><i class="fas {{ $service->icon ?? 'fa-certificate' }}"></i></div>
               <div class="sc-cat">{{ $service->category->name }}</div>
                <div class="sc-name">{{ $service->name }}</div>
                <div class="sc-desc">{{ $service->short_description }}</div>
                <span class="sc-link">Lihat Detail <i class="fas fa-arrow-right"></i></span>
              </a>
            @endforeach
          </div>
        @endforeach
      @else
        <div class="empty-state">
          <i class="fas fa-search fa-2x" style="margin-bottom:.5rem"></i><br>
          Tidak ada layanan yang ditemukan.
        </div>
      @endif
    </div>
  </div>
@endsection