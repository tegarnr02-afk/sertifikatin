{{--
    resources/views/layanan/_sidebar.blade.php
    Sidebar kontak & layanan terkait — reusable di semua halaman layanan.
--}}

{{-- Hubungi Kami --}}
<div class="sidebar-card">
    <div class="sidebar-title"><i class="fas fa-headset" style="color:#2563EB;margin-right:7px"></i>Hubungi Kami</div>
    <div class="contact-info">
        <a href="https://wa.me/628113182829" target="_blank" rel="noopener">
            <i class="fab fa-whatsapp" style="color:#22C55E"></i>
            0811-3182-829
        </a>
        <a href="tel:+628113182829">
            <i class="fas fa-phone"></i>
            0811-3182-829
        </a>
        <a href="mailto:info@sertifikatin.com">
            <i class="fas fa-envelope"></i>
            info@sertifikatin.com
        </a>
    </div>
    <a href="https://wa.me/628113182829?text=Halo, saya ingin konsultasi mengenai {{ urlencode($data['title']) }}"
       class="btn-wa-full" target="_blank" rel="noopener">
        <i class="fab fa-whatsapp"></i> Konsultasi Gratis
    </a>
</div>

{{-- Layanan Lainnya --}}
<div class="sidebar-card">
    <div class="sidebar-title"><i class="fas fa-th-list" style="color:#2563EB;margin-right:7px"></i>Layanan Lainnya</div>
    <div class="related-list">
        <a href="{{ route('layanan.pendirian-pt') }}">Pendirian PT</a>
        <a href="{{ route('layanan.pendirian-cv') }}">Pendirian CV</a>
        <a href="{{ route('layanan.iso', '9001') }}">ISO 9001 – Manajemen Mutu</a>
        <a href="{{ route('layanan.iso', '14001') }}">ISO 14001 – Lingkungan</a>
        <a href="{{ route('layanan.iso', '45001') }}">ISO 45001 – K3</a>
        <a href="{{ route('layanan.iso', '22000') }}">ISO 22000 – Pangan</a>
        <a href="{{ route('layanan.smk3') }}">SMK3 Kemnaker</a>
        <a href="{{ route('layanan.sbujk', 'pekerjaan-konstruksi') }}">SBUJK Konstruksi</a>
        <a href="{{ route('layanan.halal') }}">Sertifikat Halal</a>
        <a href="{{ route('layanan.skk') }}">SKK Konstruksi</a>
        <a href="{{ route('layanan.ahli-k3') }}">Ahli K3 Umum</a>
    </div>
</div>

{{-- Info Jam Operasional --}}
<div class="sidebar-card" style="background:#EFF6FF;border-color:#BFDBFE;">
    <div class="sidebar-title" style="color:#1D4ED8">
        <i class="fas fa-clock" style="color:#2563EB;margin-right:7px"></i>Jam Operasional
    </div>
    <p style="font-size:13px;color:#1D4ED8;margin:0;line-height:1.7">
        Senin – Minggu<br>
        <strong>08.00 – 19.00 WIB</strong>
    </p>
</div>