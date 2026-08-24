<style>
/* ═══════════════════════════════════════
   FOOTER
═══════════════════════════════════════ */
footer {
    background: var(--gray-900);
    color: rgba(255,255,255,.7);
    padding: 64px 0 0;
}
.footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 48px;
    margin-bottom: 48px;
}

/* ── Brand Column ── */
.footer-brand p {
    font-size: 14px; color: rgba(255,255,255,.55);
    line-height: 1.7; margin: 14px 0 20px;
    max-width: 280px;
}
.footer-socials { display: flex; gap: 10px; }
.footer-social {
    width: 36px; height: 36px;
    border-radius: var(--radius-sm);
    background: rgba(255,255,255,.08);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; color: rgba(255,255,255,.65);
    transition: all .2s;
}
.footer-social:hover { background: var(--blue-600); color: var(--white); }

/* ── Link Columns ── */
.footer-col h5 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px; font-weight: 700;
    color: var(--white); margin-bottom: 16px;
}
.footer-col ul li + li { margin-top: 8px; }
.footer-col ul li a {
    font-size: 13.5px;
    color: rgba(255,255,255,.55);
    transition: color .15s;
    display: flex; align-items: center; gap: 5px;
}
.footer-col ul li a:hover { color: var(--blue-300); }

/* ── Contact Column ── */
.footer-contact { display: flex; flex-direction: column; gap: 10px; }
.footer-contact-item {
    display: flex; align-items: flex-start; gap: 10px;
    font-size: 13px; color: rgba(255,255,255,.55);
}
.footer-contact-item i { color: var(--blue-400); margin-top: 2px; flex-shrink: 0; }

/* ── Bottom Bar ── */
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,.08);
    padding: 20px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.footer-bottom p   { font-size: 13px; color: rgba(255,255,255,.35); }
.footer-bottom a   { color: var(--blue-400); }

/* ── Responsive ── */
@media (max-width: 1024px) {
    .footer-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 768px) {
    .footer-grid { grid-template-columns: 1fr; gap: 28px; }
}
</style>

<footer>
    <div class="container">
        <div class="footer-grid">

            {{-- ── Brand Column ── --}}
            <div class="footer-brand">
                <a href="{{ route('home') }}" style="display:inline-block; margin-bottom:4px;">
                    <img src="{{ asset('images/logo-sertifikatin.png') }}"
                         alt="Sertifikatin Indonesia"
                         style="height: 60px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
                </a>
                <p>Platform terpercaya untuk sertifikasi ISO, legalitas bisnis, perizinan usaha, dan kompetensi kerja di seluruh Indonesia.</p>
               <div class="footer-socials">
    <a href=" https://www.instagram.com/sertifikatinaja" target="_blank" rel="noopener"
           class="footer-social" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
        </a>
        
        <a href="https://www.facebook.com/sertifikatinaja" target="_blank" rel="noopener"
           class="footer-social" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>
        
        <a href="https://www.tiktok.com/@sertifikatinaja" target="_blank" rel="noopener"
           class="footer-social" aria-label="TikTok">
            <i class="fab fa-tiktok"></i>
        </a>

        <a href="https://www.linkedin.com/company/sertifikatin" target="_blank" rel="noopener"
           class="footer-social" aria-label="LinkedIn">
            <i class="fab fa-linkedin-in"></i>
        </a>

    <a href="https://wa.me/628113182829" target="_blank" rel="noopener"
       class="footer-social" aria-label="WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>
            </div>

            {{-- ── Layanan Utama ── --}}
            <div class="footer-col">
                <h5>Layanan Utama</h5>
                <ul>
                    <li><a href="{{ route('layanan.pendirian-pt') }}"><i class="fas fa-angle-right"></i> Pendirian PT &amp; CV</a></li>
                    <li><a href="{{ route('layanan.iso', '9001') }}"><i class="fas fa-angle-right"></i> Sertifikasi ISO 9001</a></li>
                    <li><a href="{{ route('layanan.iso', '45001') }}"><i class="fas fa-angle-right"></i> Sertifikasi ISO 45001</a></li>
                    <li><a href="{{ route('layanan.smk3') }}"><i class="fas fa-angle-right"></i> SMK3 Kemnaker</a></li>
                    <li><a href="{{ route('layanan.halal') }}"><i class="fas fa-angle-right"></i> Sertifikat Halal & Ijin Edar</a></li>
                    <li><a href="{{ route('layanan.skk') }}"><i class="fas fa-angle-right"></i> SKK Konstruksi</a></li>
                    <li><a href="{{ route('layanan.ahli-k3') }}"><i class="fas fa-angle-right"></i> Ahli K3 Umum</a></li>
                </ul>
            </div>

            {{-- ── Informasi ── --}}
            {{-- ── Informasi ── --}}
            {{-- ── Informasi ── --}}
<div class="footer-col">
    <h5>Informasi</h5>
    <ul>
        <li><a href="/#iso"><i class="fas fa-angle-right"></i> Sertifikasi ISO</a></li>
        <li><a href="/#proses"><i class="fas fa-angle-right"></i> Proses Kerja</a></li>
        <li><a href="/#kenapa"><i class="fas fa-angle-right"></i> Kenapa Kami</a></li>
        <li><a href="/#testimoni"><i class="fas fa-angle-right"></i> Testimoni</a></li>
        <li><a href="{{ route('blogs.index') }}"><i class="fas fa-angle-right"></i> Blog &amp; Artikel</a></li>
        <li><a href="/#kontak"><i class="fas fa-angle-right"></i> Hubungi Kami</a></li>
    </ul>
</div>

            {{-- ── Kontak ── --}}
            <div class="footer-col">
                <h5>Hubungi Kami</h5>
                <div class="footer-contact">
                    <div class="footer-contact-item">
                        <i class="fas fa-phone"></i>
                        <span>0811-3182-829 (WhatsApp / Telepon)</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@sertifikatin.com</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Jl. DEMAK SELATAN V/22 Kota Surabaya</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Senin &ndash; Minggu: 08.00 &ndash; 19.00 WIB</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ── Bottom Bar ── --}}
    <div class="container">
    <div class="footer-bottom" style="justify-content: center;">
        <p>&copy; {{ date('Y') }} <a href="{{ route('home') }}">sertifikatin.com</a>. Hak cipta dilindungi undang-undang.</p>
    </div>
</div>
</footer>