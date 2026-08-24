@extends('layouts.app')

@section('title', $service->name . ' – Sertifikatin.com')
@section('meta_description', $service->short_description)

@push('styles')
  <style>
    .layanan-body {
      padding: 56px 0;
      background: #f8fafc;
    }

    .layanan-grid {
      display: grid;
      grid-template-columns: 1fr 340px;
      gap: 40px;
      align-items: start;
    }

    .card-section {
      background: #fff;
      border: 1px solid #E5E7EB;
      border-radius: 12px;
      padding: 28px;
      margin-bottom: 24px;
    }

    .card-section:last-child {
      margin-bottom: 0;
    }

    .section-title {
      font-size: 16px;
      font-weight: 800;
      color: #1E3A5F;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-title i {
      color: #2563EB;
    }

    .check-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .check-list li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 14px;
      color: #374151;
      line-height: 1.5;
    }

    .check-list li::before {
      content: '\f00c';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: #22C55E;
      font-size: 12px;
      margin-top: 2px;
      flex-shrink: 0;
    }

    .step-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .step-item {
      display: flex;
      gap: 14px;
      align-items: flex-start;
      position: relative;
      padding-bottom: 18px;
    }

    .step-item:last-child {
      padding-bottom: 0;
    }

    .step-item:not(:last-child)::after {
      content: '';
      position: absolute;
      left: 14px;
      top: 30px;
      bottom: 0;
      width: 1.5px;
      background: #DBEAFE;
    }

    .step-num {
      width: 30px;
      height: 30px;
      flex-shrink: 0;
      background: #EFF6FF;
      border: 1.5px solid #BFDBFE;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 800;
      color: #2563EB;
    }

    .step-text {
      font-size: 14px;
      color: #374151;
      line-height: 1.5;
      padding-top: 5px;
    }

    .sidebar-card {
      background: #fff;
      border: 1px solid #E5E7EB;
      border-radius: 12px;
      padding: 22px;
      margin-bottom: 20px;
    }

    .sidebar-card:last-child {
      margin-bottom: 0;
    }

    .sidebar-title {
      font-size: 14px;
      font-weight: 800;
      color: #1E3A5F;
      margin-bottom: 14px;
    }

    .contact-info {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .contact-info a {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13.5px;
      color: #374151;
      text-decoration: none;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #E5E7EB;
      transition: border-color .15s, background .15s;
    }

    .contact-info a:hover {
      border-color: #BFDBFE;
      background: #EFF6FF;
    }

    .contact-info a i {
      color: #2563EB;
      width: 16px;
      text-align: center;
    }

    .btn-wa-full {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 12px;
      background: #22C55E;
      color: #fff;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 700;
      text-decoration: none;
      transition: background .15s;
      margin-top: 12px;
    }

    .btn-wa-full:hover {
      background: #16A34A;
    }

    .related-list {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .related-list a {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 10px;
      border-radius: 7px;
      font-size: 13px;
      color: #374151;
      text-decoration: none;
      transition: background .12s, color .12s;
    }

    .related-list a:hover {
      background: #EFF6FF;
      color: #1D4ED8;
    }

    .related-list a::before {
      content: '';
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: #93C5FD;
      flex-shrink: 0;
    }

    @media (max-width: 768px) {
      .layanan-grid {
        grid-template-columns: 1fr;
      }
    }

    .price-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .price-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      border: 1px solid #E5E7EB;
      border-radius: 8px;
      background: #FAFAFA;
    }

    .price-label {
      font-weight: 600;
      font-size: 14px;
      color: #1E3A5F;
    }

    .price-desc {
      font-weight: 400;
      font-size: 12px;
      color: #9CA3AF;
      margin-top: 2px;
    }

    .price-value {
      font-weight: 700;
      font-size: 15px;
      color: #880f06;
      white-space: nowrap;
    }

    .price-note {
      font-size: 13px;
      color: #059669;
    }
  </style>
@endpush

@section('content')
  {{-- Hero --}}
  <section style="background: linear-gradient(135deg, #0F1E35 0%, #1E3A5F 100%); color: #fff; padding: 56px 0 48px;">
    <div class="container">
      <div
        style="display:flex; align-items:center; gap:8px; font-size:13px; color:rgba(255,255,255,.55); margin-bottom:28px; flex-wrap:wrap;">
        <a href="{{ route('home') }}" style="color:rgba(255,255,255,.55)">Beranda</a>
        <span>/</span>
        <a href="{{ route('layanan.index') }}" style="color:rgba(255,255,255,.55)">Layanan</a>
        <span>/</span>
        <span style="color:rgba(255,255,255,.85)">{{ $service->name }}</span>
      </div>
      <div style="display:flex; align-items:flex-start; gap:24px;">
        <div
          style="width:64px;height:64px;flex-shrink:0;background:rgba(59,130,246,.25);border:1.5px solid rgba(59,130,246,.4);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;color:#93C5FD;">
          <i class="fas {{ $service->icon ?? 'fa-certificate' }}"></i>
        </div>
        <div>
          <p
            style="font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#60A5FA;margin-bottom:8px">
            {{ $service->category->name }}
          </p>
          <h1 style="font-size:clamp(24px,4vw,36px);font-weight:800;line-height:1.2;margin-bottom:14px;">
            {{ $service->name }}
          </h1>
          <p style="font-size:15px;color:rgba(255,255,255,.75);max-width:680px;line-height:1.65;">
            {{ $service->short_description }}
          </p>
        </div>
      </div>
    </div>
  </section>

  {{-- CTA Bar --}}
  <div style="background:#2563EB;padding:14px 0;">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
      <p style="color:#fff;font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;margin:0;"><i
          class="fas fa-headset"></i> Konsultasi gratis, respon cepat!</p>
      <div style="display:flex;gap:10px;">
        <a href="https://wa.me/628113182829"
          style="display:flex;align-items:center;gap:6px;padding:8px 18px;border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;background:#22C55E;color:#fff;"
          target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Chat WhatsApp</a>
        <a href="tel:+628113182829"
          style="display:flex;align-items:center;gap:6px;padding:8px 18px;border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);"><i
            class="fas fa-phone"></i> 0811-3182-829</a>
      </div>
    </div>
  </div>

  {{-- Body --}}
  <div class="layanan-body">
    <div class="container">
      <div class="layanan-grid">
        {{-- Main Content --}}
        <div>
          {{-- Description --}}
          <div class="card-section">
            <h2 class="section-title"><i class="fas fa-info-circle"></i> Tentang Layanan Ini</h2>
            <p style="font-size:15px;color:#374151;line-height:1.7;">{{ $service->description }}</p>
            @if($service->featured_image)
              <img src="{{ $service->image_url }}" alt="{{ $service->name }}"
                style="width:100%;border-radius:10px;margin-top:20px;">
            @endif
          </div>

          {{-- Benefits --}}
          @if($service->benefits)
            <div class="card-section">
              <h2 class="section-title"><i class="fas fa-star"></i> Manfaat</h2>
              <ul class="check-list">
                @foreach($service->benefits as $benefit)
                  <li>{{ $benefit }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          {{-- Prices --}}
          @if($service->prices)
            <div class="card-section">
              <h2 class="section-title"><i class="fas fa-tags"></i> Harga {{ $service->name }}</h2>
              <div class="price-list">
                @foreach($service->prices as $price)
                  <div class="price-item">
                    <div>
                      <div class="price-label">{{ $price['label'] }}</div>
                      @if(!empty($price['desc']))
                        <div class="price-desc">{{ $price['desc'] }}</div>
                      @endif
                    </div>
                    <div class="price-value {{ !empty($price['note']) ? 'price-note' : '' }}">
                      {{ $price['price'] ?? '' }}
                    </div>
                  </div>
                @endforeach
              </div>
              <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Belum termasuk biaya dokumen penerapan dan kunjungan
                audit. Syarat dan ketentuan berlaku.</p>
            </div>
          @endif

          {{-- Steps --}}
          @if($service->steps)
            <div class="card-section">
              <h2 class="section-title"><i class="fas fa-list-ol"></i> Tahapan Proses</h2>
              <ol class="step-list">
                @foreach($service->steps as $i => $step)
                  <li class="step-item">
                    <div class="step-num">{{ $i + 1 }}</div>
                    <div class="step-text">{{ $step }}</div>
                  </li>
                @endforeach
              </ol>
            </div>
          @endif

          {{-- Requirements --}}
          @if($service->requirements)
            <div class="card-section">
              <h2 class="section-title"><i class="fas fa-clipboard-list"></i> Persyaratan</h2>
              <ul class="check-list">
                @foreach($service->requirements as $req)
                  <li>{{ $req }}</li>
                @endforeach
              </ul>
            </div>
          @endif
        </div>

        {{-- Sidebar --}}
        <div>
          <div class="sidebar-card">
            <div class="sidebar-title"><i class="fas fa-paper-plane" style="color:#2563eb"></i> Konsultasi Sekarang</div>
            <p style="font-size:13px;color:#64748b;margin-bottom:12px;">Dapatkan informasi lengkap dan penawaran terbaik
              dari konsultan kami.</p>
            <div class="contact-info">
              <a href="https://wa.me/628113182829" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Chat via
                WhatsApp</a>
              <a href="tel:+628113182829"><i class="fas fa-phone"></i> 0811-3182-829</a>
              <a href="mailto:info@sertifikatin.com"><i class="fas fa-envelope"></i> info@sertifikatin.com</a>
            </div>
            <a href="https://wa.me/628113182829?text=Halo, saya ingin konsultasi layanan {{ urlencode($service->name) }}"
              class="btn-wa-full" target="_blank" rel="noopener">
              <i class="fab fa-whatsapp"></i> Konsultasi Gratis
            </a>
          </div>

          {{-- Related --}}
          @if($related->count())
            <div class="sidebar-card">
              <div class="sidebar-title">Layanan Serupa</div>
              <div class="related-list">
                @foreach($related as $rel)
                  <a href="{{ route('layanan.show', $rel->slug) }}">{{ $rel->name }}</a>
                @endforeach
              </div>
            </div>
          @endif

          <div class="sidebar-card" style="background:#f0fdf4;border-color:#a7f3d0;">
            <div class="sidebar-title" style="color:#065f46;"><i class="fas fa-shield-alt" style="color:#16a34a"></i>
              Kenapa Sertifikatin.com?</div>
            <ul
              style="list-style:none;padding:0;display:flex;flex-direction:column;gap:8px;font-size:13px;color:#374151;">
              <li>✅ Pengalaman sejak 2018</li>
              <li>✅ 2.500+ klien puas</li>
              <li>✅ Proses transparan & cepat</li>
              <li>✅ Harga kompetitif</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection